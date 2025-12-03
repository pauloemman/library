<?php include('header.php'); ?>

<?php
session_start();
include('../../classes/client.php');

$id = $_SESSION['s_id'];

$data = new Users();
$row = $data->userLogs($id);

echo "Welcome " . htmlspecialchars($_SESSION['id_number']);
?>
<br><br>
<table>
    <thead>
        <tr>
            <th>Logbook ID</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Time-in</th>
            <th>Time-out</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($row as $items) { ?>
        <tr>
            <th><?php echo $items['l_id']; ?></th>
            <th><?php echo $items['s_id']; ?> / <?php echo $items['id_number']; ?></th>
            <th><?php echo $items['name']; ?></th>
            <th><?php echo $items['time_in']; ?></th>
            <?php if (!empty($items['time_out'])) { ?>
                <th style="color:green;"><?php echo $items['time_out']; ?></th>
            <?php } else { ?>
                <th style="color:red;">Not yet timed out</th>
            <?php } ?>
            <th><?php echo $items['date']; ?></th>
        </tr>
        <?php } ?>
    </tbody>
</table>


<?php include('footer.php'); ?>