#/bin/bash



#while( true ); do

    nmcli connection show --active |grep wifi


#feh option
#z randomize
#F full screen
#s stretch
#r recursive
#D slide show delay
    if [ $? -ne 0 ]; then
        su chip -c "DISPLAY=:0 /usr/bin/feh -sZF /home/chip/WIFI.png" &
        wifi-connect
        killall feh
    fi
    su chip -c "DISPLAY=:0 /usr/bin/feh -zsrZFD 5  --auto-rotate /home/chip/photoFrame"


#done




