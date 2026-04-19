<?php
$conn=mysqli_connect("localhost","root","","blog_c43_two");
header("access-allow-origin:*");
header("content-type:application/json; charset=UTF8");

if($_SERVER['REQUEST_METHOD']=="POST"){
    
    // 1- get data from $_POST
   // $title=trim(htmlspecialchars($_POST['title']));
    //$body=trim(htmlspecialchars($_POST['body']));
    //$userId=trim(htmlspecialchars($_POST['user_id']));

    // catch data from json
    // 1- get data from php://input
    $data=json_decode(file_get_contents("php://input"));
$title=trim(htmlspecialchars($data->title));
$body=trim(htmlspecialchars(($data->body)));
$userId=trim(htmlspecialchars($data->user_id));
    $errors=[];
  
    if(!empty($_FILES['image']['name'])){
        //catch image
        $image=$_FILES['image'];
        $imageName=$image['name'];
        $imageTempName=$image['tmp_name'];
        $imageSize=$image['size']/(1024*1024);
        $ext=strtolower(pathinfo($imageName,PATHINFO_EXTENSION));
        $imageError=$image['error'];
        $imageNewName=uniqid().time().$ext;  
            if($imageSize>1){
            $errors['image']="the image is too large";
        } elseif($imageError!=0){
            $errors['image']="the image has error";
        } elseif(!in_array($ext,["jpg","png","jepg"])){
            $errors['image']="the ext of image must be jpg,png or jepg";
        }

    }else{
        $imageNewName=null;
    }
    // validation
      if(empty($title)){
        $errors['title']="the title is required";
    }elseif(is_numeric($title)){
         $errors['title']="the title must be string";
    }
     if(empty($body)){
        $errors['body']="the body is required";
    }elseif(is_numeric($body)){
         $errors['body']="the body must be string";
    }
    if(!is_numeric($userId)){
        $errors['userId']=" the user Id must be numeric";
    }
     
      
    
        //insert
        if(empty($errors)){
            $query="insert into posts (`title`,`body`,`user_id`,`image`) values ('$title','$body','$userId','$imageNewName')";
            $runquery=mysqli_query($conn,$query);
            if($runquery){
                echo json_encode("data inserted sucsssfuly");
                http_response_code(200);
              if(isset($_files['image']['name'])){
                  move_uploaded_file($imageTempName,"uplodes/$imageNewName");
              }
            }else{
                echo json_encode("error while instertd data");
                http_response_code(400);
            }

        }else{
            echo json_encode(["errors are" =>$errors]);
            http_response_code(400);
        }


}else{
    echo json_encode("method not allowed");
    http_response_code(501);
}
?>