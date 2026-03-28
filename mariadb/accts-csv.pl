#!/usr/bin/perl

use strict;
use warnings;
use Text::CSV;
use DBI;
use Term::ReadKey;
use Switch;

my $host    = '<db machine>';
my $DB      = 'pwds';
my $user    = '<user>';
my $pass;

require "./pwddb-lib.pl";

$pass = '<password>';
my $dbh = &openDB ($DB, $host, $user, $pass);

my $csv = Text::CSV->new({ 
		binary		=> 1,
		auto_diag	=> 1,
		sep_char	=> ','
	});
my $file = 'accounts.csv';

my $sum = 0;
open (my $data, '<:encoding(utf8)', $file) or die "Could not open '$file' $!\n";
while (my $fields = $csv->getline ($data)) {
	print "$fields->[0] ", length ($fields->[1]), "\n";
	my $sth = $dbh->prepare ("insert into aAcct (name, url, note, groupid ) values (?,?,?,?)");
    if (! $sth->execute ($fields->[0],$fields->[1],$fields->[2],$fields->[3])) {
        print "insert of $fields->[0] failed\n";
    }
}

close $data;
&closeDB ($dbh);

