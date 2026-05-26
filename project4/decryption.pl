#!/usr/bin/perl
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 - Project 4
# April 9, 2026
#------------------------------

if(@ARGV != 1){
    die "Usage: ./decryption.pl <inputfile.enc>\n";
}

my $input_file = $ARGV[0];

die "Error: file '$input_file' is not found.\n" unless -e $input_file;
die "Error: File '$input_file' is not readable.\n" unless -r $input_file;

(my $output_file = $input_file) =~ s/\.[^.]+$//;
$output_file .= ".dec";

open(my $in, '<', $input_file) or die "Cannot open '$input_file': $!\n";
open(my $out, '>', $output_file) or die "Cannot open '$output_file': $!\n";

while(my $line = <$in>){
    print $out decrypt($line);
}
close($in);
close($out);

print "Decryption complete. Output saved to: $output_file\n";

sub decrypt{
    my $text = $_[0];
    $text =~ s/([A-Za-z0-9])/decrypt_char($1)/ge;
    return $text;
}

sub decrypt_char{
    my $c = $_[0];
    if($c ge 'A' && $c le 'Z'){
        return chr(ord('Z') - (ord($c) - ord('A')));
    }elsif($c ge 'a' && $c le 'z'){
        return chr(ord('z') - (ord($c) - ord('a')));
    }elsif($c ge '0' && $c le '9'){
        return chr(ord('9') - (ord($c) - ord('0')));
    }
    return $c;
}
