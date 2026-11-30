<html>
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

    <?php
        
        $username = "YOURUSER"
        $password = "YOURPASSW";

        require "../util/credentials.php";

        try { // if something goes wrong, throw an exception
            $dsn = "mysql:host=courses;dbname=YOURDATABASE";
            $pdo = new PDO($dsn, $username, $password);
        }
        catch(PDOexception $e) {
            echo "Connection to database failed: " . $e->getmessage();
        }

        // grab 
        $paid_result = $pdo->query("SELECT * 
                                 FROM Request
                                 JOIN User ON Request.UserID = User.UserID
                                 WHERE Request_type = \"Paid\";");
        $paid_allrows = $paid_result->fetchAll(PDO::FETCH_ASSOC);

        $free_result = $pdo->query("SELECT * 
                                 FROM Request
                                 JOIN User ON Request.UserID = User.UserID
                                 WHERE Request_type = \"Free\";");
        $free_allrows = $free_result->fetchAll(PDO::FETCH_ASSOC);
    
    ?>

    <head>
        <title>DJ Page</title>
    </head>

    <body>

        <?php
            foreach($paid_allrows as $row){
                echo "<tr>\n";
                
                echo "<td>" . htmlspecialchar($row["ReqID"]);
                echo "<td>" . htmlspecialchar($row["UserID"]);
                echo "<td>" . htmlspecialchar($row["User_name"]);
                echo "<td>" . htmlspecialchar($row["Date_time"]);
                echo "<td>" . htmlspecialchar($row["Payment_amt"]);
                echo "<td>" . htmlspecialchar($row["KFileID"]);

                echo "</tr>";
            }

            foreach($free_allrows as $row){
                echo "<tr>\n";
                
                echo "<td>" . htmlspecialchar($row["ReqID"]);
                echo "<td>" . htmlspecialchar($row["UserID"]);
                echo "<td>" . htmlspecialchar($row["User_name"]);
                echo "<td>" . htmlspecialchar($row["Date_time"]);
                echo "<td>" . htmlspecialchar($row["KFileID"]);

                echo "</tr>";
            }
        ?>

    </body>


</html>
