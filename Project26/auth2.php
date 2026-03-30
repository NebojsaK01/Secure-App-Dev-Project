<?php
	include_once 'header.php';
	if (!isset($_SESSION['u_id'])) {
	header("Location: home.php");
	} else {
		$user_id = $_SESSION['u_id'];
		$user_uid = $_SESSION['u_uid'];
	}
?>
        <section class="main-container">
            <div class="main-wrapper">
                <h2>Auth page 2</h2>
				<?php
				$allowedFiles = ['yellow.txt']; // Only allow this file to be viewed, even if other files are in the directory

				if (isset($_GET['FileToView'])) {

					// Remove any directory path from the input
					$viewFile = basename($_GET['FileToView']);

					// Only allow approved files
					if (!in_array($viewFile, $allowedFiles, true)) {
						die("Invalid file");
					}

					if (file_exists($viewFile)) {
						$fileData = file_get_contents($viewFile);
						echo htmlspecialchars($fileData, ENT_QUOTES, 'UTF-8');
					} else {
						echo "no file found";
					}
				}
?>
            </div>
        </section>

<?php
	include_once 'footer.php';
?>