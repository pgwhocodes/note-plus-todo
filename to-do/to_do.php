<!-- 
database-name : note_plus_todo
(for to-do section) 
    table-1-name :  to_do
    column-1-name : task_id
    column-2-name : task
    column-3-name : status
    id-sequence-name : to_do_seq 
-->

<?php

    $link = mysqli_connect("localhost", "root", "", "note_plus_todo");
    if(isset($_POST['insert']) && isset($_POST['task']))  {
        if(is_string($_POST['task']))    {
            $stmt = mysqli_prepare($link, "insert into to_do(task) values(?)");
            mysqli_stmt_bind_param($stmt, "s", $_POST['task']);
            if(mysqli_stmt_execute($stmt))  {
                header("Location: to_do.php");
                exit;
            }; 
        }
    }
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="to_do.css">
    <title>To do list</title>
    <style>
    </style>
</head>
<body>

    <header>
        <a href="../index.html"><div><img src="../img/yuta.jpg" class="head-icons"></div></a>
        <div><img src="../img/yuta.jpg" class="head-icons"></div>
    </header>

    <main>

        <?php
            $count_query = "select count(*) as total from to_do";
            $count_result = mysqli_query($link, $count_query);
            $row = mysqli_fetch_assoc($count_result);
            if($row['total'] == 0)  {
        ?>

        <div id="no-task">
            <img src="../img/yuta.jpg" class="no-task-img">
            <div>No tasks here yet</div>
        </div>

        <?php
            } else {
                $show_task_query = "select * from to_do";
                $tasks = mysqli_query($link, $show_task_query);
        ?>
            <form method="POST" action="" id="something">
        <?php
                while($task = mysqli_fetch_assoc($tasks)) {
                    if($task['status'] == "complete") {
        ?>

        <div class="task-box">
            <div id="check-area">
                <span class="status">complete</span>
                <input type="checkbox" name="c-checkbox[]" id="c-checkbox"></div>
            <div id="task-text">

                <?php 
                    echo htmlspecialchars($task['task'])."<br>"; 
                    echo htmlspecialchars($task['status']); 
                ?>

            </div>
        </div>  
        
        <?php
            } else {             
        ?>

        <div class="task-box">
            <div id="check-area">
                <span class="status">incomplete</span>
                <input type="checkbox" name="in-checkbox[]" id="in-checkbox"></div>
            <div id="task-text">

                <?php 
                    echo htmlspecialchars($task['task'])."<br>"; 
                    echo htmlspecialchars($task['status']); 
                ?>

            </div>
        </div>    

        <?php
                    }
                }
        ?>  
                <input type="submit" name="sumbit" value="Sub">
                        <?php
                            if(isset($_POST['submit'])) {
                                echo "done";
                            }
                        ?>
                </form>
        <?php
            if(isset($_POST['incheckbox[]'])) {
                echo "yes";
            }
            }
        ?>

    </main>

    <form method="POST" action="" id="prompt-box">
        <div class="prompt-main">
            <div id="pointer"></div>
            <textarea type="text" name="task" placeholder="What's on your list?" id="prompt-text"></textarea>
        </div> 
        <div class="prompt-footer">
            <input type="submit" name="insert" value="Done" id="submit-btn">
        </div>
    </form>

    <button id="add-task-btn">+</button>

    <script src="to_do.js"></script>
</body>
</html>