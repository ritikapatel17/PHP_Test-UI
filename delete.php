<?php 
include 'db.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql=$conn->prepare('delete from menu where id=?');
    $sql->bind_param('i',$id);
    if($sql->execute()){
      echo "<script> alter('Are you sure you want to delete this menu item?') </script>"; 
      header('Location:dashboard.php'); 

    }

    


}

?>