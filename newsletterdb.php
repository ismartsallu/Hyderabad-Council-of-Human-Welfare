
<?php 

    if($_SERVER["REQUEST_METHOD"]=='POST' && isset($_POST['submit']))
    {
        $connect = mysqli_connect('68.178.145.28', 'root', '', 'newsletter') or die('connection failed'.mysqli_connect_error());
        if(isset($_POST['emailId']))
        {
            $emailId = $_POST['emailId'];

            $sql = "INSERT INTO 'emails'('email') VALUES('$emailId')";

            $query = mysqli_query($connect,$sql);
            if($query)
            {
                echo "Subscription Successful";
            }
            else
            {
                echo "Subscription Failed";
            }
        }
    }
?>