#!/usr/bin/perl
#

use strict;
#use warnings;
use DBI;
#use POSIX;
use Term::ReadKey;

my $host	= '';
my $DB		= 'pwds';
my $puser	= '';
my $user	= '';
my $pass	= '';
my $ppass	= '';

my %group;
my %gnote;

my $dbh;

require "./pwddb-lib.pl";


#	loginid smallint unsigned not null,
#	date timestamp not null,
#	pwd varchar(30)
sub showPwds ()
{
	my ($lnum, $pidx) = @_;
	my $idx = 1;

	if ("$ppass" eq '') {
		$ppass = &getPwd ("database user ${user}'s password", $ppass);
	}
	my $dbx = &openDB ($DB, $host, $puser, $ppass); 
	
	if (!$dbh) {
		print "Problem with the password for $user\n";
		my $ans = &getAnswer ('Try again? ', 'y');
		$ans = lc ($ans);
		if ("$ans" eq 'n') {
			exit (1);
		}
	}

	# need to login to db with a different account because ruser doesn't have access to passwd table
	my $s = $dbx->prepare ("select * from passwd where loginid=?");
	$s->execute($lnum);
	print "    Date Set           Passwd\n";
	print "    ---------          ------\n";

	while (my $r = $s->fetchrow_hashref()) {
		if ($pidx eq 'a' || $pidx == $idx) {
			printf ("%20s  %s\n", $r->{date}, $r->{pwd});
		}
		$idx++;
	}
	print "\n";
	$s->finish();
	&closeDB ($dbx);
}

#	loginid smallint unsigned not null,
#	date timestamp not null,
#	hint varchar(30)
sub showPwdHints ()
{
	my ($lnum) = @_;
	my $idx = 0;

	my $sth = $dbh->prepare ("select * from hint where loginid=?");
	$sth->execute($lnum);
	print "    Date Set              Hint\n";
	print "    ---------             ----\n";
	while (my $ref = $sth->fetchrow_hashref()) {
		$idx++;
		printf ("%2d %20s  %s\n", $idx, $ref->{date}, $ref->{hint});
	}
	$sth->finish();
	print "\nNeed to see the passwd? (y/N) ";
	my $ans = <>;
	chop $ans;
	if ($ans eq 'y' || $ans eq 'Y') {
		if ($idx == 1) {
			&showPwds ($lnum, 1);
		} else {
			print "Which one from above (a,1-", $idx, ") ";
			$ans = <>;
			chop $ans;
			&showPwds ($lnum, $ans);
		}
	}
}

sub showAcctNum ()
{
	my ($acctId) = @_;

	print "\n";

	if ($ppass eq '') {
		$ppass = &getPwd ("Enter database $puser password to see passwords: ", $ppass);
	}
	my $dbx = &openDB ($DB, $host, $puser, $ppass); 

	my $sth = $dbx->prepare ("select * from aAcctNum where acctid=?");
	$sth->execute ($acctId);
	#There will be only one. There doesn't have to be a routing number
	while (my $ref = $sth->fetchrow_hashref()) {
		my $acctnum = $ref->{acctnum};
		my $routing = $ref->{routingnum};
		$sth->finish();
		&closeDB ($dbx);
		return ($acctnum, $routing);
	}
	$sth->finish();
	&closeDB ($dbx);
	print "No account number\n";
	return; 
}

#	id smallint unsigned not null auto_increment primary key, 
#	login varchar(25) not null,
#	acctid smallint unsigned not null
sub showLogins ()
{
	my ($dbh, $anum) = @_;

	print "\n";
	my $sth = $dbh->prepare ("select * from aAcct where id=?");
	$sth->execute($anum);
	while (my $ref = $sth->fetchrow_hashref()) {
		my $id = $ref->{id};
		my $url = $ref->{url};
		my $note = $ref->{note};
		print "Account:\t$ref->{name}\n";
		print "Note:\t\t$note\n" if ($note);
		print "URL:\t\t$url\n" if ($url);
		print "Display routing and account numbers (if any?) (y/N) ";
		my $ans = <>;
		chop ($ans);
		$ans = lc ($ans);
		if ($ans eq 'y') {
			my ($routing, $acctnum) = &showAcctNum ($id);
			print "Routing Number:\t$routing\n" if ($routing);
			print "Account Number:\t$acctnum\n" if ($acctnum);
		}
	}	
	$sth->finish ();


	$sth = $dbh->prepare ("select * from login where acctid=?");
	$sth->execute ($anum);
	while (my $ref = $sth->fetchrow_hashref()) {
		print "login:\t$ref->{login}\n";
		&showPwdHints ($ref->{id});
	}
	$sth->finish();
	print "\n";
}

#	id smallint unsigned not null auto_increment primary key,
#	name varchar(25) not null,
#	url  varchar(50),
#	note varchar(100),
#	groupid smallint unsigned not null,
#	acctnum char(20), 
#	routingnum char(20)
sub selectAcct ()
{
	my ($dbh, $gnum) = @_;
	my @acctnums;

	print "$group{$gnum} - $gnote{$gnum}\n";
	my $sth = $dbh->prepare ("select id,name,note from aAcct where groupid=?");
	$sth->execute($gnum);
	printf "Account Id  Account Name          Description\n";
    printf "----------  ------------          -----------\n";
	while (my $ref = $sth->fetchrow_hashref()) {
		push (@acctnums, $ref->{id});
		my $note = $ref->{note};
		printf ("   %3d      %-20s  %s\n", $ref->{id}, $ref->{name}, $note);
	}	
	$sth->finish ();
	print "Choose Account Id: ";

	my $anum = <>;
	chop $anum;	
	if (! grep (/$anum/, @acctnums)) {
		print "Error: invalid entry\n";
	} else {
		return $anum;
	}
}

sub	showGroups ()
{
	my ($dbh) = @_;
	while (1) {
		print "Group Id  Group Name                     Description\n";
		print "--------  ----------                     -----------\n";
		foreach my $id (sort keys %group) {
			printf ("   %2d     %-30s %s\n", $id, $group{$id}, $gnote{$id});
		}
		print "Choose Group Id (q to exit): ";

		my $gnum = <>;
		chop $gnum;
		if ($gnum eq 'q' || $gnum eq '') {
			return 'q';
		}
		if (! $group{$gnum}) {
			print "Error: invalid entry\n";
		} else {
			return $gnum;
		}
	}
}

$dbh = &openDB ($DB, $host, $user, $pass);

if (! $dbh) {
	print "Sorry, cannot continue.\n";
	exit (1);
}

my $sth = $dbh->prepare ("select * from aGroup");
$sth->execute();
while (my $ref = $sth->fetchrow_hashref()) {
	$group {$ref->{id}} = $ref->{name};
	$gnote {$ref->{id}} = $ref->{note};
}

$sth->finish ();

$| = 0;

while (1) {
	my $gnum = &showGroups($dbh);
	last if ($gnum eq 'q');
	my $anum = &selectAcct($dbh, $gnum);
	last if ($anum eq 'q');
	my $lnum = &showLogins($dbh, $anum);
}

$sth->finish ();
&closeDB ($dbh);

