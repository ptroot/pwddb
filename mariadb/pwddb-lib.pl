#!/usr/bin/perl
#

use DBI;
use Term::ReadKey;

sub openDB ()
{
	my ($DB, $host, $u, $p) = @_;
	my $db = DBI->connect ("DBI:MariaDB:database=$DB;host=$host", $u, $p);

	if (!$db) {
		print "There was an issue, we failed to connect to the database:\n\t", DBI->errstr(), "\n";
	}
	return $db;
}

sub closeDB ()
{
	my ($db) = @_;
	$db->disconnect();
}

sub readGroups ()
{
	my ($dbh, $gr, $nr) = @_;

	my $sth = $dbh->prepare ("select * from aGroup");
	$sth->execute();
	while (my $ref = $sth->fetchrow_hashref()) {
		#$group {$ref->{id}} = $ref->{name};
		$gr->{$ref->{id}} = $ref->{name};
		#$gnote {$ref->{id}} = $ref->{note};
		$nr->{$ref->{id}} = $ref->{note};
	}

	$sth->finish ();
}

sub showAccts ()
{
	my ($dbh) = @_;

	print "Group        Group\n";
	print " Account      Account\n";
	print "  ID           Name                      Description\n";
	print "-----------  --------                    ------------\n";
	foreach my $id (sort keys %group) {
		printf ("%2d           %-25s   %s\n", $id, $group{$id}, $gnote{$id});

		my $sth = $dbh->prepare ("select id,name,note from aAcct where groupid=?");
		$sth->execute($id);
		while (my $ref = $sth->fetchrow_hashref()) {
			printf ("     %2d        %-25s %s\n", $ref->{id}, $ref->{name}, $ref->{note});
		}
		$sth->finish ();
		print "\n";
	}
}

sub getPwd ()
{
	my ($message, $pwd) = @_;

	print "Enter $message: ";
	ReadMode( "noecho");
	chomp (my $pwd = <>);
	ReadMode ("original") ;
	print "\n";
	return $pwd;
}

sub getAnswer ()
{
	my ($message, $var) = @_;
	my $ans;
						
	print "Enter $message ($var): ";
	$ans = <>;
	chop $ans;
												
	if ("$ans" eq '') {
		return $var;
	}
	return $ans;
}

1;
