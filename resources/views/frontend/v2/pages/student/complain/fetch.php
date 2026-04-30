
<?php
//fetch.php
$connect = mysqli_connect("localhost", "root", "", "lmsajax");
$query = "
SELECT c.id,c.user_id,u.name as username,u.image as userimage,c.message,c.image,c.course_id as parent_id
FROM `comments` c left join users u on c.user_id=u.id
where c.commentable_id=1
";
$result = mysqli_query($connect, $query);
//$output = array();
while($row = mysqli_fetch_array($result))
{
 $sub_data["id"] = $row["id"];
  $sub_data["username"] = $row["username"];
 $sub_data["userimage"] = $row["userimage"];
 $sub_data["message"] = $row["message"];
  $sub_data["image"] = $row["image"];
 $sub_data["parent_id"] = $row["parent_id"];
 $data[] = $sub_data;
}
foreach($data as $key => &$value)
{
 $output[$value["id"]] = &$value;
}
foreach($data as $key => &$value)
{
 if($value["parent_id"] && isset($output[$value["parent_id"]]))
 {
  $output[$value["parent_id"]]["nodes"][] = &$value;
 }
}
foreach($data as $key => &$value)
{
 if($value["parent_id"] && isset($output[$value["parent_id"]]))
 {
  unset($data[$key]);
 }
}
echo json_encode($data);
/*echo '<pre>';
print_r($data);
echo '</pre>';*/

?>
