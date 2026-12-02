<?php 
include 'db.php';

header('Content-type:text/csv');
header('Content-disposition:attachment; filename:menu.csv');

$output=fopen('php://output','w');
fputcsv($output,array('ID','Dish_name','Category','Food_type','Price','Available_date','description'));

$result=$conn->query('select * from menu ');
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}



?>