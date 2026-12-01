<!DOCTYPE html>
<!--***************************************************************************

CSCI 466                       GROUP PROJECT                     DUE: 04DEC2026

PROGRAMMERS: Tom Bernstein     - z2017107
             Shawn DeCorrevont - z1979724
             Kyler Dunn        - z2067174


PURPOSE:    This file contains the html and php which generate the DJ's web 
            interface for the Karaoke Management System

NOTES:
****************************************************************************-->

<!-- This php sets up the PDO object, defines a few utility functions, and
     contains code to handle form submission. -->

<html>

    <?php
        
        $username = "USER";
        $password = "PASS";

        try { // if something goes wrong, throw an exception
            $dsn = "mysql:host=courses;dbname=DATABASE";
            $pdo = new PDO($dsn, $username, $password);
        }
        catch(PDOexception $e) {
            echo "Connection to database failed: " . $e->getmessage();
            exit;
        }
        
        function print_headers($is_paid){
            echo "<tr>";
            echo "<th>Date/Time</th>";
            echo "<th>User ID</th>";
            echo "<th>User Name</th>";
            if($is_paid){
                echo "<th>Payment Amount</th>";
            }
            echo "<th>Song Title</th>";
            echo "<th>Artist</th>";
            echo "<th>Karaoke File name</th>";
            echo "<th>Karaoke File ID</th>";
            echo "</tr>";

        }
        function print_rows($is_paid, $allrows){
            foreach($allrows as $row){
                echo "<tr>\n";
                
                echo "<td>" . htmlspecialchars($row["Date_time"]);
                echo "<td>" . htmlspecialchars($row["UserID"]);
                echo "<td>" . htmlspecialchars($row["User_name"]);
                if($is_paid){
                    echo "<td>" . htmlspecialchars($row["Payment_amt"]);
                }
                echo "<td>" . htmlspecialchars($row["Song_name"]);
                echo "<td>" . htmlspecialchars($row["Artist_name"]);
                echo "<td>" . htmlspecialchars($row["File_name"]);
                echo "<td>" . htmlspecialchars($row["KFileID"]);
                echo "<td>
                        
                        <form method=\"POST\" action=\"\" style=\"margin:0\">
                            <input type=\"hidden\" name=\"reqid\" 
                                   value=\"" . htmlspecialchars($row["ReqID"]) ."\"></input>
                            <input type=\"hidden\" name=\"requser\" 
                                   value=\"" . htmlspecialchars($row["User_name"]) ."\"></input>
                            <input type=\"hidden\" name=\"reqsong\" 
                                   value=\"" . htmlspecialchars($row["Song_name"]) . "\"></input>
                            <button type=\"submit\" name=\"choose\">
                                Select
                            </button>
                        </form>
                      </td>";
                

                echo "</tr>";
            }
        }

        //current sort criteria defaults to amount paid, otherwise set based on request 
        $current_sort = ($_GET["paid_sort"] ?? "amount") === "time" ? "time" : "amount";

        //order_by is inserted into the SELECT statement
        $order_by = $current_sort === "time" ? "Date_time" : "Payment_amt DESC";

        //next_sort is the opposite of current_sort
        $next_sort = $current_sort === "time" ? "amount" : "time";

        //the label on the button should display the opposite option of the current sort
        //criteria.
        $sort_label = $current_sort === "time" ? "Sort by amount paid" : "Sort by time";

        
        $selected_song = "";
        $selected_user = "";
        
        if(isset($_POST["choose"])){

            $selected_id = $_POST["reqid"] ?? "";
            $selected_song = $_POST["reqsong"] ?? "";
            $selected_user = $_POST["requser"] ?? "";

            $choose_sql = "DELETE FROM Request
                           WHERE ReqID = :rid";

            $prepared = $pdo->prepare($choose_sql);
            $prepared->execute([":rid" => $selected_id]);

        }

        //grab all rows for the paid and free queues.
        $paid_result = $pdo->query("SELECT * 
                                 FROM Request
                                 JOIN User ON Request.UserID = User.UserID
                                 JOIN Version ON Request.KFileID = Version.KFileID
                                 JOIN Song ON Version.SID = Song.SID
                                 JOIN Artist ON Song.AID = Artist.AID
                                 WHERE Req_type = \"prio\"
                                 ORDER BY $order_by;");
        
        $paid_allrows = $paid_result->fetchAll(PDO::FETCH_ASSOC);

        $free_result = $pdo->query("SELECT * 
                                 FROM Request
                                 JOIN User ON Request.UserID = User.UserID
                                 JOIN Version ON Request.KFileID = Version.KFileID
                                 JOIN Song ON Version.SID = Song.SID
                                 JOIN Artist ON Song.AID = Artist.AID
                                 WHERE Req_type = \"norm\"
                                 ORDER BY Date_time;");

        $free_allrows = $free_result->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <head>
        <title>DJ Karaoke Manager</title>
    </head>

    <body>
        
        
        <h1>Karaoke Request Management System</h1>
        <h3>Paid Queue</h3>

        <table border = "1">
        <?php
            print_headers(true);
            print_rows(true, $paid_allrows);
        ?>
        </table>
        
        <form method="GET" action="">
            <button type="submit" name="paid_sort" value="<?php echo $next_sort?>">
                <?php echo $sort_label;?>
            </button>
        </form>
       
        <br/><br/>
        <h3>Free Queue</h3>
        <table border = "1">
        <?php

            print_headers(false);
            print_rows(false, $free_allrows);
        ?>
        </table>

        <h3>Currently Singing:</h3>
        <?php 
            if($selected_user != "" && $selected_song != ""){
                echo htmlspecialchars($selected_user) 
                . " is singing " 
                . htmlspecialchars($selected_song);
            }
        ?>

    </body>


</html>
