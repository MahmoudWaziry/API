<?php
require_once 'conn.php';
/*
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // لتفعيل الاستثناءات

try {
$conn=mysqli_connect("localhost","root","","blog_c43_two");
 // غيّر لاسم قاعدة البيانات الصحيح
    echo "✅ تم الاتصال بقاعدة البيانات بنجاح";
} catch (mysqli_sql_exception $e) {
    // هنا يتم تنفيذ الكود لو فشل الاتصال
    echo "❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
    exit();
}
/*if($conn=mysqli_connect("localhost", "root", "", "blog_c43_two")){
    echo "sucess";
}else{
    echo "❌ فشل الاتصال بقاعدة البيانات: ";
}*/
if($_SERVER['REQUEST_METHOD']=="GET"){
    $query="select * from users";
    $runQuery=mysqli_query($conn,$query);
    if(mysqli_num_rows($runQuery)>0){

        $users=json_encode(mysqli_fetch_all($runQuery,MYSQLI_ASSOC));
        echo "<pre>";
        var_dump($users);
    }else{
        echo json_encode("no data founded");
        http_response_code(404);
    }
    
    

}else{
    echo json_encode("method not allowed");
    http_response_code(501);

}
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// نجعل mysqli ترمي Exceptions بدل تحذيرات
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
*/
