<!DOCTYPE html>
<html lang="en">
<head>
    <title>PhotoFrame Wifi configuration</title>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #4CAF50;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input[type="text"], input[type="password"] {
            width: 95%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        select{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }


        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>


<?php

if(isset($_POST['wifi']) && isset($_POST['password'])){
    echo "test connexion<br/>";
    exec("sudo -u root -n nmcli device wifi connect ".$_POST['wifi']." password ".$_POST['password'], $output, $retval);

    if( $retval == 0 ){
        echo "connexion reussi <br/>";
//        exec("sudo -u root -n nmcli connection delete photoFrame", $output, $retval);

        exec("sudo -u root -n killall feh", $output, $retval);
        echo $retval;
        print_r($output);
    }else{
        echo "connexion echec <br/>";

        exec("sudo -u root -n nmcli device wifi hotspot con-name photoFrame ssid photoFrame password photoFrame");
    }
}
?>


    <div class="container">
        <h1>Wi-Fi Configuration</h1>
        <form Method="POST" action="./" accept-charset="utf8" >
            <label for="ssid">Wi-Fi SSID (Network Name):</label>


            <select name="wifi" id="wifi" placeholder="Enter your Wi-Fi SSID">
                <?php
                    exec('cat wifi ', $output, $retval);
                    foreach ($output as $wifi) {
                        echo "<option value=\"".$wifi."\">".$wifi."</option>\n";
                    }

                ?>
            </select>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter Wi-Fi password" required>

            <input type="submit" value="Save Configuration">
        </form>

        <div class="footer">
            <p>PhotoFrame Wifi configuration</p>
        </div>
    </div>

</body>

</html>
