        <?php
        session_start();

        function check_role(array $required_roles): void{
         $user_role = $_SESSION['user_role'] ?? null;

        if(!isset($_SESSION['user_role'])){
                header("Location: login.php");
                exit();
                }

                 if (!in_array($user_role, $required_roles)) {
                        http_response_code(403);
                        die("You don't have permission to see this page.");
                }
        }