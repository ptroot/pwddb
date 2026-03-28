#!/usr/bin/perl

use strict;
use DBI;
use Term::ReadKey;
use Switch;

my $host	= '';
my $DB		= 'pwds';
my $user	= '';
my $pass;

my %group;
my %gnote;
my $dbh;

require './pwddb-lib.pl';

#	Passwd
#	loginid smallint unsigned not null,
#	date timestamp not null,
#	pwd varchar(30)
#
#	hint
#	loginid smallint unsigned not null,
#	date timestamp not null,
#	hint varchar(30)
sub addPwdHint ()
{
	my ($dbh) = @_;
	my @loginid;

	my $sth = $dbh->prepare("select l.login,l.acctid,l.id,a.name from login l inner join aAcct a where l.acctid=a.id");
	$sth->execute();
	print "Login Id  Login                     Account\n";
	print "--------  -----                     -------\n";
	while (my $ref = $sth->fetchrow_hashref()) {
		printf ("  %2d      %-25s %s\n", $ref->{id}, $ref->{login}, $ref->{name});
		$loginid[$ref->{id}] = $ref->{login};
	}
	$sth->finish();

	my $done = 0;
	my ($loginid, $passwd, $repeat, $hint );
	while (! $done) {
		print "Enter new passwd\n";
		$loginid = &getAnswer ('login id from above', $loginid);
		$passwd = &getPwd ("password", $passwd);
		$repeat = &getPwd ("confirm password", $repeat);
		$hint = &getAnswer ("hint for password)", $hint);

		if ("$loginid" eq '') {
			print "Must select a login id\n";
			next;
		}

		if ("$passwd" ne "$repeat") {
			print "Passwords do not match\n";
			next;
		}

		print "Login:           $loginid[$loginid]\n";
		print "Passwd:          ", '*' x length ($passwd), "\n";
		print "Confirm          ", '*' x length ($repeat), "\n";
		print "Hint:            $hint\n";

		print "Is this correct? (y/N) ";
		my $ans = <>;
		chop $ans;
		if ("$ans" eq 'y' || "$ans" eq 'Y') {
			$done = 1;
		}	
	}

	my ($sec,$min,$hour,$mday,$mon,$year,$wday,$yday,$isdst)=localtime(time);
	my $date = sprintf "%4d-%02d-%02d %02d:%02d:%02d\n",$year+1900,$mon+1,$mday,$hour,$min,$sec;

	my $sth = $dbh->prepare ("insert into passwd (loginid, pwd, date) values (?,?,?)");
	if (! $sth->execute ($loginid,$passwd,$date)) {
		print "insert of password failed\n";
	}
	$sth->finish();	

	my $sth = $dbh->prepare ("insert into hint (loginid, hint, date) values (?,?,?)");
	if (! $sth->execute ($loginid,$hint,$date)) {
		print "insert of password hint failed\n";
	}
	$sth->finish();	
}

#	id smallint unsigned not null auto_increment primary key, 
#	login varchar(25) not null,
#	acctid smallint unsigned not null
sub addLogin ()
{
	my ($dbh) = @_;
	&showAccts ($dbh);

	my $done = 0;
	my ($login, $acctid, $passwd, $repeat, $hint );
	while (! $done) {
		print "Enter new account information:\n";
		$login = &getAnswer ('login', $login);
		$acctid =  &getAnswer ('account number from above', $acctid);
		$passwd = &getPwd ("password", $passwd);
		$repeat = &getPwd ("confirm password", $repeat);
		$hint = &getAnswer ("hint for password)", $hint);

		if ("$login" eq '') {
			print "Account login cannot be empty\n";
			next;
		}
		if ("$acctid" eq '') {
			print "Must select an account\n";
			next;
		}

		if ("$passwd" ne "$repeat") {
			print "Passwords do not match\n";
			next;
		}

		print "Account number:  $acctid\n";
		print "Login:           $login\n";
		print "Passwd:          ", '*' x length ($passwd), "\n";
		print "Confirm          ", '*' x length ($repeat), "\n";
		print "Hint:            $hint\n";

		print "Is this correct? (y/N) ";
		my $ans = <>;
		chop $ans;
		if ("$ans" eq 'y' || "$ans" eq 'Y') {
			$done = 1;
		}	
	}


	my $sth = $dbh->prepare ("insert into login (login, acctid) values (?,?)");
	if (! $sth->execute ($login,"$acctid")) {
		print "insert of $login failed\n";
	}
	$sth->finish();	

	my $sth = $dbh->prepare ("select id from login where login=? and acctid=?");
	$sth->execute($login, $acctid);

	my $loginid;
	while (my $ref = $sth->fetchrow_hashref()) {
		# should only be one
		$loginid = $ref->{id};
	}
	$sth->finish();	
	print "id is $loginid\n";

	my ($sec,$min,$hour,$mday,$mon,$year,$wday,$yday,$isdst)=localtime(time);
	my $date = sprintf "%4d-%02d-%02d %02d:%02d:%02d\n",$year+1900,$mon+1,$mday,$hour,$min,$sec;

	my $sth = $dbh->prepare ("insert into passwd (loginid, pwd, date) values (?,?,?)");
	if (! $sth->execute ($loginid,$passwd,$date)) {
		print "insert of password failed\n";
	}
	$sth->finish();	

	my $sth = $dbh->prepare ("insert into hint (loginid, hint, date) values (?,?,?)");
	if (! $sth->execute ($loginid,$hint,$date)) {
		print "insert of password hint failed\n";
	}
	$sth->finish();	
}

sub addAcctNum ()
{
	my ($dbh, $acctid) = @_;
	my $acctnum;
	my $routingnum;

	$acctnum = &getAnswer ('Account number', $acctnum);
	$routingnum =  &getAnswer ('Routing number (if needed)', $routingnum);

	my $sth = $dbh->prepare ("insert into aAcctNum (acctid, acctnum, routingnum) values (?,?,?)");
	if (! $sth->execute ($acctid,$acctnum,$routingnum)) {
		print "insert of account number failed\n";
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
sub addAccount ()
{
	my ($dbh ) = @_;
	my $group;
	&showAccts ($dbh);

	my $done = 0;
	my ($name, $url, $note, $group, $acctnum, $routingnum);
	while (! $done) {
		print "Enter new account information:\n";
		$name = &getAnswer ('name', $name);
		$url =  &getAnswer ('URL', $url);
		$note = &getAnswer ("description", $note);
		$group = &getAnswer ("group number from above", $group);

		if ("$name" eq '') {
			print "Account name cannot be empty\n";
			next;
		}
		if ("$group" eq '') {
			print "Must select a group number\n";
			next;
		}

		print "Group:           $group{$group}\n";
		print "Account:         $name\n";
		print "URL:             $url\n";
		print "Description:     $note\n";

		print "Is this correct? (y/N) ";
		my $ans = <>;
		chop $ans;
		$ans = lc ($ans);
		if ("$ans" eq 'y') {
			$done = 1;
		}	
	}

	my $sth = $dbh->prepare ("insert into aAcct (name, url, note, groupid) values (?,?,?,?)");
	if (! $sth->execute ("$name","$url","$note",$group,)) {
		print "insert of $group failed\n";
	}

	$sth->finish();	
	print "Do you want to add account and routing numbers? (y/N) ";
	my $ans = <>;
	chop ($ans);
	$ans = lc ($ans);
	if ("$ans" eq 'y') {
		$sth = $dbh->prepare ("select id from aAcct where name=? and note=?");
		my $ref = $sth->execute($name, $note);
		#There will be only one.
		while (my $ref = $sth->fetchrow_hashref()) {
			my $acctid = $ref->{id};
			&addAcctNum ($dbh, $acctid);
			$sth->finish ();
			return;
		}
	}	

	print "\n";
}

sub	addGroup ()
{
	my ($dbh) = @_;
	print "Current Groups:\n";
	foreach my $id (sort keys %group) {
		printf ("%2d) %s	- %s\n", $id, $group{$id}, $gnote{$id});
	}

	my $group;
	while (1) {
		print "Name of new Group (enter to cancel): ";

		$group = <>;
		chop $group;
		return
			if ($group eq '');
		print "$group: Is this correct?(y/N) ";
		my $ans = <>;
		chop $ans;
		if ( $ans eq 'y' || $ans eq 'Y') {	
			last;
		}
	}

	print "Enter Description of group: ";
	my $note = <>;
	chop $note;

	print "$group, $note\n";
	my $sth = $dbh->prepare ("insert into aGroup (name,note) values (?,?)");
	if (! $sth->execute ($group, $note)) {
		print "insert of $group failed\n";
	}

	$sth->finish();	
	print "\n";
}


$| = 0;

while (!$dbh) {
    my $pwd;
    $pwd = &getPwd ("database user ${user}'s password", $pwd);
    $dbh = &openDB ($DB, $host, $user, $pwd);

    if (!$dbh) {
        print "Problem with the password for $user\n";
        my $ans = &getAnswer ('Try again? ', 'y');
        $ans = lc ($ans);
        if ("$ans" eq 'n') {
            exit (1);
        }
    }
}

&readGroups ($dbh, \%group, \%gnote);

my @T= ('Groups', 'Accounts', 'Logins', 'Passwords');

while (1) {
	print "Add to which table?\n";
	for (my $idx=0; $idx <= $#T; $idx++) {
		printf ("%2d) %s\n", $idx+1, $T[$idx]);
	}
	print "Choice: ";
	my $ans = <>;
	chop $ans;

	if ($ans eq '' || $ans eq 'q') {
		last;
	}

	switch ($ans) {
		case 1		{ &addGroup ($dbh); &readGroups ($dbh, \%group, \%gnote); }
		case 2		{ &addAccount ($dbh); }
		case 3		{ &addLogin ($dbh); }
		case 4		{ &addPwdHint ($dbh); }
		else		{  print "Invalid Entry\n"; }
	}
}

&closeDB ($dbh);

#select g.name,g.note,a.name,url,login,l.id,hint from aGroup g
#inner join aAcct a on g.id=a.groupid
#inner join login l on a.id=l.acctid;
#inner join passwd p on l.id=p.loginid;
