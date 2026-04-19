<?php
$conn=mysqli_connect("localhost","root","","blog_c43_two");
header("content-type:application/json; charset=utf8");
header("access-allow-origin:*");
if(!$conn){
    echo json_encode("connection failed");
    http_response_code(500);
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="GET"){
    if(isset($_GET['id'])){
        $id=$_GET['id'];
    
    $query="SELECT * FROM users WHERE id = $id";
    $runQuery=mysqli_query($conn,$query);
    if($runQuery && mysqli_num_rows($runQuery) > 0) {
        $user=json_encode(mysqli_fetch_assoc($runQuery));
        var_dump($user
    );
    }else{
        echo json_encode("no data found");
        http_response_code(404);    
    }}else{
        echo json_encode("id not provided");
        http_response_code(400);
    }


}else{
    echo json_encode("method not allowed");
    http_response_code(501);
}