<?php
	session_start();
	$username = "USER";
	$password = "PASS";
	
	try { // if something goes wrong, an exception is thrown
	$dsn = "mysql:host=courses;dbname=DATABASE";
	$pdo = new PDO($dsn, $username, $password);
	}
	catch(PDOexception $e) { // handle that exception
	echo "Connection to database failed: " . $e->getMessage();
	}
	
	if($_POST['newUser'] !== null){
		$_SESSION['UserID'] = null;
		$_SESSION['user'] = null;
		$_SESSION['song'] = null;
	}

	if($_SESSION['sort'] === null){ $_SESSION['sort'] = true; }
	$selectedSort = $_POST['sort'];
	
	if($_POST['searchSubmit'] !== null){
		$_SESSION['search'] = $_POST['search'];
	}
	
	$search = '%' . $_SESSION['search'] . '%';
	$searchSQL = "SELECT Song_name, Version.KFileID, Artist_name, Version_desc, Contr_name
		      FROM Song
		      JOIN Artist ON Song.AID = Artist.AID
		      JOIN Version ON Song.SID = Version.SID
		      LEFT JOIN ContributesTo ON Song.SID = ContributesTo.SID
		      LEFT JOIN Contributor ON ContributesTo.CID = Contributor.CID
		      WHERE Song_name LIKE :artistSearch
		      OR Artist_name LIKE :songSearch
		      OR Contr_name LIKE :contrSearch";
	if($selectedSort === "Song_name" || $selectedSort === "Artist_name" || $selectedSort === "Version_desc"){
		if($selectedSort !== $_SESSION['prevSort']){ $_SESSION['sort'] = true; }
		$_SESSION['prevSort'] = $selectedSort;

		if($_SESSION['sort']){
			$searchSQL .= " ORDER BY $selectedSort ASC";
			$_SESSION['sort'] = !$_SESSION['sort'];
		}
		else{
			$searchSQL .= " ORDER BY $selectedSort DESC"; 
			$_SESSION['sort'] = !$_SESSION['sort'];
		}
	}

	$preparedSearch = $pdo->prepare($searchSQL); 
	$searchSuccess = $preparedSearch->execute([':songSearch' => $search,
					       	   ':artistSearch' => $search,
						   ':contrSearch' => $search]);
	$searchResult = $preparedSearch->fetchAll();

	if($_SERVER['REQUEST_METHOD'] === 'GET') { $_SESSION['song'] = null; }
	if($_POST['song'] != null){
		$_SESSION['song'] = $_POST['song'];
	}

	$song = $_SESSION['song'];
	$user = $_POST['user'];
	$queue = $_POST['queue'];
	$amount = $_POST['paymentAmount'];
	if($amount === null || $amount === "" || $amount < 0 || $queue === "norm"){
		$amount = 0;
	}
	if($_SESSION['UserID'] !== null){ $UserID = $_SESSION['UserID']; }
	else { $UserID = null; }
?>

<!DOCTYPE HTML>

<html>
	<head>
		<title>Karaoke Sign-up</title>
	</head>
	
	<body>
		<?php
		if($song == null){
			echo '<form method="POST">
				<input type="text" id="search" name="search" placeholder="Search for your song here.">
				<input type="submit" name="searchSubmit" value="Submit">
			      ';
			echo '<button name="newUser" value="1">New User</button>';
			if($_POST['searchSubmit'] != null || $_POST['sort'] != null){
				echo '<table border="1">
					<tr>
					 <th><button name="sort" value="Song_name">Song</button></th>
					 <th><button name="sort" value="Artist_name">Artist</button></th>
					 <th><button name="sort" value="Version_desc">Version</button></th>
					 <th>Select</th>
					</tr>';
				foreach($searchResult as $row){
					echo '<tr><td>';
					echo $row['Song_name'];
					echo '</td><td>';
					echo $row['Artist_name'];
					echo '</td><td>';
					echo $row['Version_desc'];
					echo '</td><td>';
					echo '<button type="submit" name="song" value="' . $row['KFileID'] . '">Select</button>';
					echo '</td></tr>';
				};
					
				echo '</table></form></br>';
			}
		}
		else{
			echo '<form method="POST">';
				
				if($UserID === null){
					echo '<input type="text" id="user" name="user" placeholder="Enter your name to sign up.">';
				} else { 
					echo 'Signing up as: ' . $_SESSION['user'];
				        echo '</br>';
					echo '<button name="newUser" value="1">New User</button>';
				}
			echo 	'</br>
				<select name="queue">
					<option value="norm">Normal Queue</option>
					<option value="prio">Priority Queue</option>
				</select>
				</br>
				<input type="text" id="paymentAmount" name="paymentAmount" placeholder="Enter payment amount.">
				</br>
				<button type="submit" name="submit" value="submit">Submit</button>
			      </form>';
			if($song && $queue && ($user || $UserID)){
				//Submit to DJ & User
				try{
					$pdo->beginTransaction();
					if($UserID === null){
						$submitUserSQL = "INSERT INTO User
								  (User_name)
								  VALUES (:user)";
						$preparedUser = $pdo->prepare($submitUserSQL);
						$userSuccess = $preparedUser->execute([':user' => $user]);
		
						$userIDSQL = "SELECT UserID
							      FROM User
							      WHERE User_name = :user
							      ORDER BY UserID DESC";
						$preparedID = $pdo->prepare($userIDSQL);
						$preparedID->execute([':user' => $user]);
						$UserID = $preparedID->fetchColumn();
					}

					$submitQueueSQL = "INSERT INTO Request
						           (Req_type, KFileID, UserID, Payment_amt, Date_time)
						           VALUES (:queue, :song, :userid, :amount, NOW())";
					$preparedQueue = $pdo->prepare($submitQueueSQL);
					$queueSuccess = $preparedQueue->execute([':song' => $song,
										 ':userid' => $UserID,
										 ':queue' => $queue,
										 ':amount' => $amount]);
					$pdo->commit();

					if($user !== null && $user !== ""){
						$_SESSION['user'] = $user;
					}
					$_SESSION['UserID'] = $UserID;
					$_SESSION['song'] = null;
					$song = null;

					echo '</br>Request submitted';

					echo '<form method="GET">
					      <button type="submit">New Request</button>
					      </form>';
				}
				catch(PDOException $e){
					if($pdo->inTransaction()){
						$pdo->rollBack();
					}

					echo '</br>Request failed';
				}
			}
		}
		?>
	</body>

</html>

