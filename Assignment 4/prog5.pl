#!/usr/bin/perl
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 4
# March 22, 2026
#------------------------------

print "Enter first number: ";
my $num1 = <STDIN>;
chomp($num1);

print "Enter second number: ";
my $num2 = <STDIN>;
chomp($num2);

my $product = $num1 * $num2;
print "The product is $product\n";
