#!/usr/bin/bash
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 3
# February 8, 2026
#------------------------------
regex='^[a-zA-Z_]+[a-zA-Z0-9_]*$'

if [[ "$1" =~ $regex ]]; then
   echo "yes"
else
   echo "no"
fi
