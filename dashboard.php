<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <?php
        session_start();
         include "./components/navbar.php";
    ?>
    <main role="main" class="col-md-5 ml-sm-auto col-lg-10 px-md-4 w-100">

        <div class="container-fluid p-4 d-flex flex-column mb-2">
            <div class="card-header d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h1">Visitors</h1>  
                 <a class="btn btn-dark" href="newVisitor.html">Add New Visitor</a>      
            </div>

            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-striped table-sm table table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>School</th>
                        <th>Purpose</th>
                    </tr>
                    </thead>

                    <tbody>
                        <?php
                            include 'functions/connectdb.php';
                            $visitor = getAllVisitors(); //call getAllInvoice function
                            //loop all products and display
                            foreach($visitor as $Visitor ){
                            
                            $Initial = $Visitor['vis_mname'][0] ?? null;  

                            $vis_name = $Visitor['vis_lname'].', ' .$Visitor['vis_fname'].' ' .$Initial;
                        ?>
                            <tr>   
                                <td><?=$Visitor['vis_id']?></td>
                                <td><?=$vis_name?></td>
                                <td><?=$Visitor['visit_date']?></td>
                                <td><?=$Visitor['visit_time']?></td>
                                <td><?=$Visitor['vis_address']?></td>
                                <td><?=$Visitor['vis_contact']?></td>
                                <td><?=$Visitor['location_type']?></td>
                                <td><?=$Visitor['visit_purpose']?></td>
                            </tr>
                        <?php  }?>
                    </tbody>
            </table>
        </div>
            </div>
        </div>
      

        
    </main>

    <?php
        include "./cards.php";
    ?>
    <script src="js/bootstrap.js"> </script>
</body>
</html>