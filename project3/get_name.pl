#!/usr/bin/perl
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Project 3
# April 9, 2026
#------------------------------

if(@ARGV != 1){
    print "Please enter one argument only.\n";
    exit;
}

my $username = $ARGV[0];
my $found = 0;

open(FH, '/etc/passwd.bak') or die "Cannot open file: $!";

while($_ = <FH>){
    chomp;
    my @fields = split /:/;
    
    if($fields[0] eq $username){
        print "User ID: $fields[2]\n";
        print "Home directory: $fields[5]\n";
        $found = 1;
        last;
    }
}

close(FH);

unless($found){
    print "User: $username does not exist.\n";
}

