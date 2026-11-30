/*************************************************************************************
CSCI 466-1                     GROUP PROJECT                    DUE: 13NOV2026

PROGRAMMERS: Tom Bernstein     - z2017107
             Shawn DeCorrevont - z1979724
             Kyler Dunn        - z2067174

PURPOSE:    The purpose of this file is to create the webpage which allows users
            to register/queue a song under a username. that username is added to the 
            database under User(for registration) and Request (to add to song queue).
*************************************************************************************/



<?php



$username = 'YOURUSER';
$password = 'YOURPASSW';

if (!isset($username, $password))
{
    die("Database credentials are missing.");
}

try
{
    $dsn = "mysql:host=courses;dbname=YOURDATABASE";
    $pdo = new PDO($dsn, $username, $password);
}
catch (PDOException $e)
{
    error_log($e->getMessage());
    die("Connection to database failed.");
}

$searchResult = [];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

if ($_SERVER['REQUEST_METHOD'] === 'GET')
{
    unset($_SESSION['song']);
}

// Search for songs by title or artist.
if (isset($_POST['searchSubmit']))
{
    $search = '%' . ($_POST['search'] ?? '') . '%';

    $searchSQL = "SELECT Song_name, Version.KFileID,
                         Artist_name, Version_desc
                  FROM Song
                  JOIN Artist ON Song.AID = Artist.AID
                  JOIN Version ON Song.SID = Version.SID
                  WHERE Song_name LIKE :songSearch
                  OR Artist_name LIKE :artistSearch";

    try
    {
        $preparedSearch = $pdo->prepare($searchSQL);
        $preparedSearch->execute([
            ':songSearch' => $search,
            ':artistSearch' => $search
        ]);
        $searchResult = $preparedSearch->fetchAll();
    }
    catch (PDOException $e)
    {
        error_log($e->getMessage());
        $message = 'Unable to search for songs.';
    }
}

// Save the selected karaoke file ID.
if (isset($_POST['song']))
{
    $_SESSION['song'] = $_POST['song'];
}

$song = $_SESSION['song'] ?? null;
$user = trim($_POST['user'] ?? '');
$queue = $_POST['queue'] ?? '';
$amount = $_POST['paymentAmount'] ?? 0;

// Insert a request after the signup form is submitted.
if (isset($_POST['submit']))
{
    if (!$song || $user === '' ||
        !in_array($queue, ['Free', 'Paid'], true))
    {
        $message = 'Please complete all required fields.';
    }
    elseif ($queue === 'Paid' &&
            (!is_numeric($amount) || $amount <= 0))
    {
        $message = 'Please enter a valid payment amount.';
    }
    else
    {
        if ($queue === 'Free')
        {
            $amount = 0;
        }

        try
        {
            // VERIFY SCHEMA: use the actual user table and columns.
            $userSQL = "SELECT UserID FROM `User`
                        WHERE User_name = :username";
            $preparedUser = $pdo->prepare($userSQL);
            $preparedUser->execute([':username' => $user]);
            $userID = $preparedUser->fetchColumn();

            if ($userID === false)
            {
                $insertUserSQL = "INSERT INTO `User` (User_name)
                                  VALUES (:username)";

                $preparedUser = $pdo->prepare($insertUserSQL);

                $preparedUser->execute([
                    ':username' => $user
                ]);

                $userID = $pdo->lastInsertId();
           
            }
                // VERIFY SCHEMA: use the actual request table and columns.
                $insertSQL = "INSERT INTO Request
                              (UserID, KFileID, Req_type, Payment_amt, Date_time)
                              VALUES
                              (:uid, :fileid, :queue, :payment, NOW())";

                $preparedInsert = $pdo->prepare($insertSQL);

                $preparedInsert->execute([
                    ':payment' => $amount,
                    ':queue' => $queue,
                    ':fileid' => $song,
                    ':uid' => $userID
                ]);

                unset($_SESSION['song']);
                $_SESSION['message'] = 'Successfully signed up for karaoke!';

                header('Location: signup.php', true, 303);
                exit;
            
        }
        catch (PDOException $e)
        {
            error_log($e->getMessage());
            $message = 'Unable to submit song request.';
        }
    }
}
?>

<html>
<head>
    <title>Karaoke Sign up</title>
</head>
<body>
    <h1>Karaoke Sign up</h1>

    <?php if ($message !== '') { ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php } ?>

    <?php if ($song === null) { ?>

        <form method="POST">
            <input type="text" name="search"
                   placeholder="Search for your song here.">
            <input type="submit" name="searchSubmit" value="Search">

            <?php if (isset($_POST['searchSubmit'])) { ?>
                <table border="1">
                    <tr>
                        <th>Song</th>
                        <th>Artist</th>
                        <th>Version</th>
                        <th>Select</th>
                    </tr>

                    <?php foreach ($searchResult as $row) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Song_name']) ?></td>
                            <td><?= htmlspecialchars($row['Artist_name']) ?></td>
                            <td><?= htmlspecialchars($row['Version_desc']) ?></td>
                            <td>
                                <button type="submit" name="song"
                                    value="<?= htmlspecialchars($row['KFileID']) ?>">
                                    Select
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </table>

                <?php if (empty($searchResult) && $message === '') { ?>
                    <p>No songs found.</p>
                <?php } ?>
            <?php } ?>
        </form>

    <?php } else { ?>

        <form method="POST">
            <input type="text" name="user"
                   placeholder="Enter your username." required>
            <br><br>

            <select name="queue">
                <option value="Free">Normal Queue</option>
                <option value="Paid">Priority Queue</option>
            </select>
            <br><br>

            <input type="number" name="paymentAmount"
                   placeholder="Enter payment amount." min="0" step="0.01">
            <br><br>

            <button type="submit" name="submit" value="submit">
                Submit
            </button>
        </form>

        <p><a href="signup.php">Choose another song</a></p>

    <?php } ?>
</body>
</html>

