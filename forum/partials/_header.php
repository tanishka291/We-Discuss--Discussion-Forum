<?php
session_start();
// if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){

// }

echo '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
  <a class="navbar-brand" href="/forum">WeDiscuss</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="/forum">Home</a>
      </li>
      <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" role="button" id="navbarDropdown" href="#" 
  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Top Categories
  </a>
  <div class="dropdown-menu" aria-labelledby="navbarDropdown">';

$sql = "SELECT category_name, category_id FROM `categories` LIMIT 4";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
  echo '<a class="dropdown-item" href="threadlist.php?catid=' . $row['category_id'] . '">' . $row['category_name'] . '</a>';

}
echo '</div>
  </li>
</ul>
</div>';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {

  echo '<form class="form-inline my-2 my-lg-0" action="search.php">
  <input class="form-control mr-sm-2" name="search" type="search" placeholder="Search" aria-label="Search">
  <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        <p class="text-light my-0 mx-2"> Welcome ' . $_SESSION['useremail'] . '</p>
        <a href="partials/_logout.php" class="btn btn-outline-success ml-2">Log out</a></button>
        </form>';
} else {

  echo '<form class="form-inline my-2 my-lg-0" role="search" action="search.php">
      <input class="form-control mr-sm-2" name="search" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-success my-2 my-sm-0" type="submit">Search</button>
      </form>
            <div class= "mx-2">
        <button type="button" class="btn btn-outline-success" data-toggle="modal" data-target="#loginModal">Login</button>
        <button type="button" class="btn btn-outline-success" data-toggle="modal" data-target="#signupModal">Signup</button>
        </div>';
}

echo '</div>
          </div>
          </nav>';


include 'partials/_loginModal.php';
include 'partials/_signupModal.php';

if (isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == "true") {
  echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
            <strong>Success!</strong> You can login now
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>';
}

?>
