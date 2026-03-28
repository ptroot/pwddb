#!/usr/bin/perl
#

use strict;
use DBI;
use Term::ReadKey;
use Switch;

my $host        = '';
my $DB          = 'pwds';
my $user        = '';
my $pass;

my %group;
my %gnote;

my $dbh;

require	"./pwddb-lib.pl";

# delete a password
# 	delete from passwd where date=$datestamp;
# 	delete from hint  where date=$datestamp;
sub deletePwdHint ()
{
	my ($id, $date) = @_;

	my $sth = $dbh->prepare ("delete from passwd where date=? and loginid=?");
	if (! $sth->execute ($date, $id)) {
		print "Failed to delete password\n";
	}
	$sth->finish ();

	my $sth = $dbh->prepare ( "delete from hint where date=? and loginid=?");
	if (! $sth->execute ($date, $id)) {
		print "Failed to delete password hint\n";
	}
	$sth->finish ();
}

sub listLogins ()
{
	my $lref = $_[0];

	my $sth = $dbh->prepare("select l.login,l.acctid,l.id,a.name from login l inner join aAcct a where l.acctid=a.id");
	$sth->execute();
	print "Login Id  Login                     Account\n";
	print "--------  -----                     -------\n";
	while (my $ref = $sth->fetchrow_hashref()) {
		printf ("  %2d      %-25s %s\n", $ref->{id}, $ref->{login}, $ref->{name});
		${$lref}[$ref->{id}] = $ref->{login};
	}
	$sth->finish();

}

# provide list of logins 
# have user chose which to delete
# call deletePwdHint to complete
sub choosePwdHint ()
{
	my @loginid;
	my $loginid;

	&listLogins (\@loginid);

	while (1) {
		$loginid = &getAnswer ('login id to delete from above', $loginid);

		if ("$loginid" eq '') {
			print "Must select a login id\n";
			next;
		}

		if ($loginid[$loginid] eq '') {
			print "Invalid selection. Must be one of the above ids\n";
			next;
		}

		print "Login:           $loginid[$loginid]\n";
		print "Is this correct? (y/N) ";
		my $ans = <>;
		chop $ans;
		if ("$ans" eq 'y' || "$ans" eq 'Y') {
			last;
		}
	}

	my %hint;
	my %pwd;
	my $sth = $dbh->prepare ("select * from hint where loginid=?");
	$sth->execute ($loginid);
	while (my $ref = $sth->fetchrow_hashref()) {
		$hint {$ref->{date}} = $ref->{hint};
		print "$ref->{date} $ref->{hint}\n";
	}
	$sth->finish();

	print "   Date       Time     Hint                           Password\n";
	print "   ----       ----     ----                           --------\n";
	my $idx = 1;
	my @dates;
	my $sth = $dbh->prepare ("select * from passwd where loginid=?");
	$sth->execute ($loginid);
	while (my $ref = $sth->fetchrow_hashref()) {
		$dates [$idx] = $ref->{date};
		$pwd {$ref->{date}} = $ref->{pwd};
		printf ("%2d %s %-30s %s\n", $idx, $dates [$idx], $hint{$ref->{date}}, $ref->{pwd});	
		$idx++;
	}
	$sth->finish();

	$idx--;
	if ($idx == 0) {
		print "No passwords\n";
		return;
	} elsif ($idx == 1) {
		printf ("%2d %s %-30s %s\n", $idx, $dates [$idx], $hint{$dates[$idx]}, $pwd{$dates[$idx]});	
		print "Is this correct? (y/N) ";
		my $ans = <>;
		chop $ans;
		lc ($ans);
		if ("$ans" ne 'y') {
			&deletePwdHint ($loginid, $dates[$idx]);
			return;
		}
	} else {
		my $ans;
		while (1) {
			$ans = &getAnswer ("Choose password to delete (a,1-$idx)",$idx);

			if ("$ans" eq 'a') {
				$ans = &getAnswer ('Delete all passwords? Confirm (y/N)', 'n');
				if ("$ans" eq 'y' || "$ans" eq 'Y') {
					for (my $i=1; $i <= $idx; $i++) {
						&deletePwdHint ($loginid, $dates[$i]);
					}
					last;
				} else {
					next;
				}
			}
			if ("$idx" eq '') {
				print "Must select a password line\n";
				next;
			}

			if ($dates[$idx] eq '') {
				print "Invalid selection. Must be one of the above ids\n";
				next;
			}

			printf ("%2d %s %-30s %s\n", $idx, $dates [$idx], $hint{$dates[$idx]}, $pwd{$dates[$idx]});	
			print "Is this correct? (y/N) ";
			my $ans = <>;
			chop $ans;
			if ("$ans" eq 'y' || "$ans" eq 'Y') {
				&deletePwdHint ($loginid, $dates[$idx]);
				last;
			}
		}
	}
}

#
# delete all passwords of a login
#   delete from passwd where loginid=$id;
#   delete from hint  where loginid=$id;

sub deleteLogin ()
{
	my ($id) = @_;

	print "Deleting $id\n";
	my $sth = $dbh->prepare ("delete from login where id=?");
	if (! $sth->execute ($id)) {
		print "Failed to delete login\n";
		return;
	}
	$sth = $dbh->prepare ("delete from passwd where loginid=?");
	if (! $sth->execute ($id)) {
		print "Failed to delete password\n";
	}
	$sth->finish ();

	 $sth = $dbh->prepare ( "delete from hint where loginid=?");
	if (! $sth->execute ($id)) {
		print "Failed to delete password hint\n";
	}
	$sth->finish ();
}

sub chooseLogin ()
{
	my @loginid;
	
	&listLogins (\@loginid);

	my $loginid = &getAnswer ('login to delete', '');

	if ("$loginid[$loginid]" eq '') {
		print "Invalid Entry\n";
		return;
	}
	printf ("Deleting %s including all passwords\n", $loginid[$loginid]);
	my $ans = &getAnswer ("y to confirm deletion", 'n');
	$ans = lc ($ans);
	if ($ans eq 'y') {
		&deleteLogin ($loginid);
	}
}


# delete an account
#   delete from aAcct where id=$id;
#   	or
#   delete from aAcct where name=$name;
# THEN
#   select id from login where acctid=$acctid;
#   delete from login where acctid=$acctid;
#  THEN
#     delete passwd and hint
sub deleteAccount ()
{
	my ($acctid) = @_;
	
	my $sth = $dbh->prepare ("delete from aAcct where id=?");
	if (! $sth->execute ($acctid)) {
		print "Failed to delete account\n";
		return;
	}
	$sth->finish();

	my $sth = $dbh->prepare ("delete from aAcctNum where id=?");
	if (! $sth->execute ($acctid)) {
		print "Failed to delete account number\n";
		return;
	}
	$sth->finish();

	$sth = $dbh->prepare ("select id from login where acctid=?");
	$sth->execute ($acctid);
	while (my $r = $sth->fetchrow_hashref()) {
		&deleteLogin ($r->{id});
	}
	$sth->finish();
}

sub chooseAccount ()
{
	my @id;

	print "Acct Id  Account                   Description\n";
	print "-------  -------                   -----------\n";

	my $sth = $dbh->prepare ("select * from aAcct");
	$sth->execute ();
	while (my $r = $sth->fetchrow_hashref()) {
		printf (" %2d)     %-25s %s\n", $r->{id}, $r->{name}, $r->{note});
		push (@id, $r->{id});
	}

	my $acctid = &getAnswer ("account id for deletion", '');

	if (!grep (/$acctid/, @id)) {
		print "Invalid Entry\n";
		return;
	}

	my $sth = $dbh->prepare ("select * from aAcct where id=?");
	$sth->execute ($acctid);
	my $r = $sth->fetchrow_hashref();
	print "Deleting the following (including all logins and passwords)\n"; 
	print "Account Id:  $r->{id}\n";
	print "Account:     $r->{name}\n";
	print "URL:         $r->{url}\n";
	print "Description: $r->{note}\n";
	print "Group Id:    $r->{groupid}\n";
	print "Routing num: $r->{routingnum}\n" if ($r->{routingnum});
	print "Account num: $r->{acctnum}\n" if ($r->{acctnum});
	print "\n";

	my $ans = &getAnswer ("y to confirm deletion", 'n');
	$ans = lc ($ans);
	if ("$ans" eq 'y') {
		&deleteAccount ($acctid);
	}
}



#  delete a group
#     delete from aGroup where id=$id
#   then
#      all accounts with groupid
#      all logins with accountid
#      all passwords with loginid
#      all hints with loginid

sub deleteGroup ()
{
	my ($groupid) = @_;
	
	my $sth = $dbh->prepare ("delete from aGroup where id=?");
	if (! $sth->execute ($groupid)) {
		print "Failed to delete group\n";
		return;
	}
	$sth->finish();

	$sth = $dbh->prepare ("select id from aAcct where groupid=?");
	$sth->execute ($groupid);
	while (my $r = $sth->fetchrow_hashref()) {
		&deleteAccount ($r->{id});
	}
	$sth->finish();
}
sub chooseGroup ()
{
	my @id;

	print "Group Id  Group Name                Description\n";
	print "--------  ----------                -----------\n";

	my $sth = $dbh->prepare ("select * from aGroup");
	$sth->execute ();
	while (my $r = $sth->fetchrow_hashref()) {
		printf (" %2d)     %-25s %s\n", $r->{id}, $r->{name}, $r->{note});
		push (@id, $r->{id});
	}

	my $groupid = &getAnswer ("group id for deletion", '');

	if (!grep (/$groupid/, @id)) {
		print "Invalid Entry\n";
		return;
	}

	my $sth = $dbh->prepare ("select * from aGroup where id=?");
	$sth->execute ($groupid);
	my $r = $sth->fetchrow_hashref();
	print "Deleting the following (including all accounts, logins, and passwords)\n"; 
	print "GroupId:     $r->{id}\n";
	print "Group:       $r->{name}\n";
	print "Description: $r->{note}\n";
	print "\n";

	my $ans = &getAnswer ("y to confirm deletion", 'n');
	$ans = lc ($ans);
	if ("$ans" eq 'y') {
		&deleteGroup ($groupid);
	}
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
	print "delete from which table?\n";
	for (my $idx=0; $idx <= $#T; $idx++) {
		printf ("%2d) %s\n", $idx+1, $T[$idx]);
	}
	my $ans = & getAnswer ("desired action", 'q');
	$ans = lc ($ans);
	if ($ans eq '' || $ans eq 'q') {
		last;
	}

	switch ($ans) {
		case 1          { &chooseGroup (); &readGroups ($dbh, \%group, \%gnote); }
		case 2          { &chooseAccount (); }
		case 3          { &chooseLogin (); }
		case 4          { &choosePwdHint (); }
		else            { print "Invalid Entry\n"; }
	}
}

&closeDB ($dbh);

