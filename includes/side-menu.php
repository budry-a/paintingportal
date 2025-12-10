<div class="side-menu animate-dropdown outer-bottom-xs">
    <div class="head"><i class="icon fa fa-align-justify fa-fw"></i> Genre</div>        
    <nav class="yamm megamenu-horizontal" role="navigation">
  
        <ul class="nav">
            <li class="dropdown menu-item">
             <?php
                include ('includes/config.php');
                $sqlQuery = "SELECT * FROM genre ";
                $result = $pdo->query($sqlQuery);
                $rowCount = $result->rowCount();
                for ($i = 0; $i < $rowCount; ++ $i) {
                    $row = $result->fetch();
                    echo '<li>';
                    echo '<a href="genre.php?id=' . $row["id"] . '">' . $row["genreName"] . '</a>';
                    echo '</li>';
                }
             ?>
                        
			</li>
		</ul>
    </nav>
</div>