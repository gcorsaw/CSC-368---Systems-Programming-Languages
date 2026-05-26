#!/usr/bin/perl
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 4
# March 22, 2026
#------------------------------

print "Enter the radius: ";
my $radius = <STDIN>;
chomp($radius);

if($radius < 0){
    print "The circumference is 0\n";
}else{
   my $circumference = 2 * 3.14 * $radius;
   print "The circumferences is $circumference\n";
}
