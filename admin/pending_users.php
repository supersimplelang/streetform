    <?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require '../vendor/autoload.php';

    // if(!isset($_SESSION["user_data"]) || $_SESSION['user_data']['role']  !== "Admin"){
    //     http_response_code(404); 
    //     echo "<h1>404 PAGE NOT FOUND!</h1>";
    //     exit; 
    // }


    // if(isset($_GET['user_id'])){
    //     $type = $_GET['type'];
    //     $id = $_GET['user_id'];

    //     $status = ($type === 'approve') ? 'Approved' : 'Rejected';

        
    //     $stmt_user = $conn->prepare("SELECT email, first_name,last_name FROM user WHERE user_id =:id ");
    //     $stmt_user->execute(['id'=>$id]);
    //     $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);

    //     if($user_data){
    //         $user_email = $user_data['email'];

    //     $stmt = $conn->prepare( "UPDATE user
    //                                     SET status = :status
    //                                     WHERE user_id = :id");

    //     $res = $stmt->execute([
    //                                     "status" => $status,
    //                                     "id" => $id
    //                                 ]);

    //     if($res){
    //         $mail = new PHPMailer(true);

    //         try {
    //             $mail->isSMTP();
    //                 $mail->Host       = 'smtp.gmail.com';
    //                 $mail->SMTPAuth   = true;
    //                 $mail->Username   = "captinangelo2004@gmail.com"; 
    //                 $mail->Password   = 'afma jpry bmok pdtx';
    //                 $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    //                 $mail->Port       = 587;

    //                 //Recipient
    //                 $mail->setFrom('your-gmail@gmail.com', 'Street Form');
    //                 $mail->addAddress($user_data['email']);
    //                 $mail->isHTML(true);
    //                 // Dynamic Email Content
    //             if($type === 'approve') {
    //                 $mail->Subject = 'Account Approved';
    //                 $mail->Body    = "Hello ".$user_data['first_name'].", your account is now <b>Approved</b>!";
    //             } else {
    //                 $mail->Subject = 'Account Update';
    //                 $mail->Body    = "Hello ".$user_data['first_name'].", unfortunately your account request was <b>Rejected</b>.";
    //             }
    //                 $mail->send();
    //                 echo "<script>window.location.href='index.php?page=approvals';</script>";
    //                 exit;
    //         } catch (Exception $e) {
    //                 echo "Error: {$mail->ErrorInfo}";
    //                 exit;
    //         }
    //     }
    //         exit;  
    //     }
    //     exit;
    // }


    // if(isset($_GET['status'])){
    //     $status = $_GET['status'];

    //      $sql = "SELECT u.user_id,
    //        u.first_name,
    //        u.last_name,
    //        u.email,
    //        u.gender,
    //        r.role_name,
    //        u.status 
    //         FROM user u
    //         JOIN role r
    //         ON u.role_id = r.role_id
    //         WHERE r.role_name IN ('Customer', 'Seller')";

    //     if($status != ''){
    //         $sql .= " And status = :status";
    //         $stmt = $conn->prepare($sql);
    //         $stmt->execute(['status' => $status]);
    //     }else{
    //         $stmt = $conn->query($sql);
    //     }
    //     $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //       if (ob_get_length()) ob_clean(); 
          
    //      header('Content-Type: application/json');
    //     echo json_encode($users);
    //     exit; 
    // }

    $sql = "SELECT * FROM user u
            JOIN role r
            ON r.role_id = u.role_id
            WHERE status=:status";

    $stmt = $conn->prepare($sql);

    $stmt->execute(['status'=> 'Pending']);

    $pending_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    ?>

    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/028d43d741.js" crossorigin="anonymous"></script>
    <title>Approvals</title>
</head>
<body>
     
<div class="bg-white rounded">
    <div class="bg-gray-100 card-header px-5 py-2 border-b-1 border-gray-300">
        <b class="text-sm text-gray-500">Pending List</b>
    </div>


    <div class="p-10">
          <div class="flex flex-col lg:flex-row justify-between items-center gap-4 mb-6">
            <!-- <div class="flex items-center gap-4 overflow-x-auto pb-2 w-full lg:w-auto">
                <button onclick="userStatusSection(this, '')" class="tab-btn px-4 py-2 text-sm font-medium border-b-2 border-gray-800 text-gray-900 whitespace-nowrap">All</button>
                <button  onclick="userStatusSection(this, 'Pending')" class="tab-btn px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Pending</button>
                <button  onclick="userStatusSection(this, 'Approved')" class="tab-btn px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Approved</button>
                <button onclick="userStatusSection(this,'Rejected')" class="tab-btn px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Rejected</button>
            </div> -->
        
        <div class="flex items-center gap-3 w-full lg:w-auto">
            <div class="relative flex-grow lg:w-64">
                <input type="text" placeholder="Search Users..." class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <span class="absolute left-3 top-2.5 text-gray-400 flex items-center justify-center">
                    <i class="fa-brands fa-sistrix"></i>
                </span>
            </div>
           
        </div>
    </div>
        

    <!-- Table Container -->
    <div class="bg-white shadow-sm border border-2 border-gray-300">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold">
                <tr>

                    <th class="p-4 text-center">#</th>
                    <th class="p-4 text-center">Image</th>
                    <th class="p-4 text-center">Name</th>
                    <th class="p-4 text-center">Email</th>
                    <th class="p-4 text-center">Gender</th>
                    <th class="p-4 text-center">Role</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <?php  foreach ($pending_users as $pending_user ):?>
                    <tr class="hover:bg-gray-50">
                                <td class="p-4 text-center">
                                    <span class="font-medium text-gray-900">
                                        <?php echo $pending_user['user_id']?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="w-10 h-10 rounded-full bg-pink-100 overflow-hidden border border-gray-200">
                                            <img src="https://i.pravatar.cc" alt="avatar">
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-medium text-gray-900">
                                         <?php echo $pending_user['first_name']?>
                                         <?php echo $pending_user['last_name']?>
                                    </span>
                                </td>

                                <td class="p-4 text-gray-500">
                                       <?php echo $pending_user['email']?>
                                </td>

                                <td class="p-4 text-center">
                                      <?php echo $pending_user['gender']?>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase">
                                    <?php echo $pending_user['role_name']?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-400 text-white">
                                         <?php echo $pending_user['status']?>
                                    </span>
                                </td>
                                <td class="p-4 relative group">
                                <button class="flex items-center gap-1 bg-gray-800 text-white px-4 py-2 text-xs font-bold rounded shadow-sm hover:bg-black transition-all">
                                    <span class="text-xs">ACTION</span> 
                                    <span class="relative ml-2 w-3 h-3 flex items-center justify-center transition-all">
                                        <i class="fas fa-chevron-down absolute transition-all duration-200 group-hover:opacity-0 group-hover:scale-0"></i>
                                        <i class="fas fa-chevron-up absolute transition-all duration-200 opacity-0 scale-0 group-hover:opacity-100 group-hover:scale-100"></i>
                                    </span>
                                </button>

                  
                                <div class="absolute hidden group-hover:block z-50 mt-1 w-40 bg-white border border-black shadow-[4px_4px_0_rgba(0,0,0,1)] rounded-sm overflow-hidden left-0">
                                    <button onclick="handleAction('approve', ${user.user_id})" class="w-full text-left px-4 py-3 text-xs font-bold text-green-600 hover:bg-green-50 transition-colors cursor-pointer">
                                        <i class="fas fa-check mr-2"></i> APPROVE
                                    </button>
                                    
                                    <div class="border-t border-black"></div>

                                    <button onclick="handleAction('reject', ${user.user_id})" class="w-full text-left px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                        <i class="fas fa-times mr-2"></i> REJECT
                                    </button>
                                </div>
                                </td>
                        </tr> 
             <?php endforeach?>

            </tbody>
        </table>
    </div>
</div>
</div>


<!-- <script src="./js/fetchUsers.js"></script> -->
</body>
</html>



