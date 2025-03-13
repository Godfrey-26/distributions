</main>

<input type="hidden" name="" id="id" value="<?php
 if(isset($_SESSION['uid'])){
    echo $_SESSION['uid'];
 }else if(isset($_SESSION['aid'])){
    echo $_SESSION['aid'];
 }
 ?>
 ">
 <script src="bootstrap/dist/js/bootstrap.bundle.min.js"></script>
 <script src="assets/chart.js/dist/chart.umd.js"></script>
 <script src="handlers/controllers/events/component/navigation.js"></script>
 <script src="handlers/events/main/toggles/pagenavigator.js"></script>
 <script type="module" src="handlers/events/main/filter.js"></script>
 <script type="module" src="handlers/events/main/search.js"></script>
</body>
</html>