<!DOCTYPE html>
<html lang="en">
    <?php
        $pageTitle = 'Rank List';
        require './components/head.php';
    ?>

<body class="d-flex flex-column">
    <?php require './components/navbar.php'?>
    <?php
        require_once './database/connection.php';
        require_once './database/participate.php';

        $participate = new Participate($conn);
        $data = $participate->getAllParticipates($_GET['id']);
    ?>
    <div class="content container py-4">
        <h1><span class="text-primary"><?php echo $data[0]['title']?></span> Rank</h1>
        <table class="table">
            <thead>
                <th scope="col">Name</th>
                <th scope="col">Points</th>
                <th scope="col">Date of submition</th>
            </thead>
            <tbody>
                <?php
                    foreach($data as $d){
                        echo '<tr>';
                        echo '<td>'.$d['username'].'</td>';
                        echo '<td>'.$d['points'].'</td>';
                        echo '<td>'.$d['created_at'].'</td>';
                        echo '</tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>
    <?php require './components/footer.php'?>
</body>
</html>