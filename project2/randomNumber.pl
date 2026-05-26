#!/usr/bin/perl
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 - Project 2
# April 9, 2026
#------------------------------

#generates a random number from 1 to 50
my $random_number = int(rand(50))+1;
my $user_input = "";
my $guess_count = 0;

while(1){
    print "Enter your guess: ";
    $user_input = <STDIN>;
    chomp($user_input); #removes the newline character
    
    #Checks to see if the user wants to quit
    if($user_input eq 'quit' || $user_input eq 'exit'){
        print "Thanks for playing! Goodbye!\n";
        last; #ends the loop
    }
    
    #Validate input is a nubmer between 1 and 50
    if($user_input =~ /^\d+$/ && $user_input >= 1 && $user_input <= 50){
        $guess_count++;
        if($user_input == $random_number){
            print "Congratulations! You guessed it in $guess_count guess(es)!\n";
            last; #ends the loop
        }elsif($user_input > $random_number){
            print "Lower\n";
        }else{
            print "Higher\n";
        }
    } else{
        print "Invalid input. Please enter a number between 1 and 50, or quit/exit.\n";
    }
}
