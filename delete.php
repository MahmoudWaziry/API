<?php
$conn = mysqli_connect("localhost", "root", "", "blog_c43_two");
header("content-type:application/json;charset=utf8");
header("access-allow-origin:*");
if($_SERVER['REQUEST_METHOD']=="POST"){
    //delete code here
//    if(isset($_GET['id'])){
//         $id=$_GET['id'];
//     }else{
//         echo json_encode("id not provided");
//         http_response_code(400);
//     }
//     $uri=$_SERVER['REQUEST_URI'];

    $uriArray=explode("/",$_SERVER['REQUEST_URI']);
    $id =  end($uriArray);
    $query="select * from posts where id=$id";
    $runQuery=mysqli_query($conn,$query);

    if(mysqli_num_rows($runQuery)==1){
        $data=mysqli_fetch_assoc($runQuery);
        $query="delete from posts where id=$id";
        $runQuery=mysqli_query($conn,$query);
        if($runQuery){
        
            echo json_encode("data deleted successfuly");
            http_response_code(200);
        }else{
            echo json_encode("error while deleting data");
            http_response_code(300);
        }   

    } else {
        echo json_encode("error: data not found");
        http_response_code(404);
    }
} else {
    echo json_encode("method not allowed");
    http_response_code(405);
}
?>