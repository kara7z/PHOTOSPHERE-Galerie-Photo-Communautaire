<?php
// class User
// {

//   public string $name;
//   private string $email;
//   private string $password;
//   private int $age;
//   private array $users = [];
//   function __construct($name, $email, $password, $age)
//   {
//     $this->name = $name;
//     $this->email = $email;
//     $this->password = $password;
//     $this->age = $age;
//   }
//   function setName($name)
//   {
//     $this->name = $name;
//   }
//   function setAge($age)
//   {
//     $this->age = $age;
//   }
//   function setEmail($email)
//   {
//     $this->email = $email;
//   }
//   function setPassword($password)
//   {
//     $this->password = $password;
//   }
//   function setUser(User $user)
//   {
//     $users = $user;
//   }
// }
// class UserManager
// {
//   private array $users = [];

//   public function addUser(User $user)
//   {
//     $this->users[] = $user;
//   }
//   public function viewUsers()
//   {
//     $count = 0;
//     if (count($this->users) == 0) {
//       echo "No user avaible\n";
//       return;
//     }
//     foreach ($this->users as $user) {
//       $count++;
//       echo "\nUSER N" . $count . "- {$user->name}";
//     }
//   }
//   public function deleteUsers()
//   {
//     if (count($this->users) == 0) {
//       return;
//     }
//     echo "\nenter user number:";
//     $input = (int) trim(fgets(STDIN));
//     if (!is_int($input)) {
//       echo "\nPlease enter a number:";
//     }
//     if ($input > count($this->users) || $input < 1) {
//       echo "\nthis user not founded";
//     }
//     unset($this->users[$input - 1]);
//     $this->users = array_values($this->users);
//   }
//   public function GetUserIndex() {}
// }
// $userManager = new UserManager();
// function Menu()
// {
//   $AppStatus = true;
//   while ($AppStatus) {
//     echo "\n==== Hello in kara App ====\n";
//     echo "1. Add user\n";
//     echo "2. view users\n";
//     echo "3. delete user\n";
//     echo "0. exit\n";
//     echo "your choice: ";
//     $choice = trim(fgets(STDIN));
//     switch ($choice) {
//       case "1":
//         $AppStatus = false;
//         addUser();
//         break;
//       case "2":
//         $AppStatus = false;
//         viewUser();
//         break;
//       case "3":
//         $AppStatus = false;
//         deleteUser();
//         break;
//       case "0":
//         $AppStatus = false;
//         break;
//       default:
//         echo "invalid option\n";
//     }
//   }
// }
// function addUser()
// {
//   global $userManager;
//   echo "==== add user ====";
//   echo "\nPlease Enter user name: ";
//   $user_name = trim(fgets(STDIN));
//   echo "\nPlease Enter user email: ";
//   $user_email = trim(fgets(STDIN));
//   echo "\nPlease Enter user password: ";
//   $user_password = trim(fgets(STDIN));
//   echo "\nPlease Enter user age: ";
//   $user_age = trim(fgets(STDIN));
//   $user = new User($user_name, $user_email, $user_password, $user_age);
//   $userManager->addUser($user);
//   echo "\nyour user was added by success\n";
//   Menu();
//   // User->setUser() =$temp;
// }
// function viewUser()
// {
//   global $userManager;
//   echo "==== view user ====\n";
//   $userManager->viewUsers();
//   Menu();
// }
// function deleteUser()
// {
//   global $userManager;
//   echo "==== delete user ====\n";
//   $userManager->viewUsers();
//   $userManager->deleteUsers();
//   Menu();
// }

// Menu();
?>
<!DOCTYPE html>
<html>

<body>
  <form action="index.php" method="post">
    <label for="email">email:</label>
    <input type="email" name="email">
    <br>
    <label for="password">password:</label>
    <input type="password" name="password">
    <button type="submit">submit</button>
  </form>

</body>

</html>
