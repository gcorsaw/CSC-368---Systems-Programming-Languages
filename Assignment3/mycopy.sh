#!/usr/bin/bash
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 3
# February 8, 2026
#------------------------------
from="$1"
to="$2"
if [ -z $from ];then
echo "Source file name?"
read from
fi
if [ -z $to ];then
echo "Destination file name?"
read to
fi
