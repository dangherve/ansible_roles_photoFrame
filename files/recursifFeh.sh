#!/bin/bash

if [ $# -eq 0 ]; then
    echo "need directory"
else

    if [ $# -eq 1 ]; then
        r=3
    else
        r=$2
    fi

    if [ $r -ne 0 ]; then

        cd "$1"
        for files in *; do
                if [ -d "$files" ]; then
                    /usr/local/sbin/recursifFeh.sh "$files" $(($r-1))
                fi
        done
        DISPLAY=:0 /usr/bin/feh -zsdZFY -D 1 --auto-rotate --on-last-slide quit "$1"
    else
        echo $1
        DISPLAY=:0 /usr/bin/feh -zsdZFY -D 1 --auto-rotate --on-last-slide quit "$1"

    fi

fi
