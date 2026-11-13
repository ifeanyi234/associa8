Fatal error: Uncaught ArgumentCountError: The number of elements in the type definition string must match the number of bind variables in C:\xampp\htdocs\associa8\admin\proc-update-admission-status.php:202 Stack trace: #0 C:\xampp\htdocs\associa8\admin\proc-update-admission-status.php(202): mysqli_stmt_bind_param(Object(mysqli_stmt), 'issssssss', 1, 'ASC-008', 'guye', 'Chuka Eze', 'guye@gmail.com', '$2y$10$jNn2ioja...', '80783231', 'ASC-008', 'active', '2026-11-13') #1 {main} thrown in C:\xampp\htdocs\associa8\admin\proc-update-admission-status.php on line 202

- This is the error am getting when i try adding admitting applicant directly to members without cbt

  $db_name = "aledoypr_associa8";
  $db_user = "aledoypr_associa8";
  $db_password = "Associa8_234";
