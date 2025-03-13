<?php

if(isset($_SESSION['aid']))
{
?>

<div class="navigation box ">
     <ul class="navigation--list list-group">
        <li class="closenavigation d-none"><span  onclick="closeNavigation(event)"><i class="fa fa-close"></i></span></li>
        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'home'? 'active':''?>" >
        <a href="route/home" class="nav__link">
            <i class="fa fa-home"></i> Home
        </a>
        </li>
        <li class="list-group-item nav--item dropdown-sticky">
            <div class="dropdown">
                <a><i class="fa fa-crown"></i> Administrator</a>
            </div> 
            <ul class="list-group submenu--list">
                
                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'configurations'? 'active':''?> ">
                <a href="route/configurations" class="submenu-link link"><i class="link-anchor fa fa-building"></i> Configurations</a>
                </li>

                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'productionconfig'? 'active':''?> ">
                <a href="route/productionconfig" class="submenu-link link"><i class="link-anchor fa fa-screwdriver"></i> Production Config</a>
                </li>

                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'vaults'? 'active':''?> ">
                <a href="route/vaults" class="submenu-link link"><i class="link-anchor fa fa-warehouse"></i> Vaults</a>
                </li>

                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'productkeyinfo'? 'active':''?> ">
                <a href="route/productkeyinfo/typelist" class="submenu-link link"><i class="link-anchor fa fa-info-circle"></i> Product Info</a>
                </li>
                

                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'users'? 'active':''?> ">
                <a href="route/users" class="submenu-link link"><i class="link-anchor fa fa-users"></i> Users</a>
                </li>

                </li>


            </ul>

        </li>

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'inventory'? 'active':''?>" >
        <a href="route/inventory" class="nav__link">
            <i class="fa fa-boxes"></i> Inventory
        </a>

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'distributions'? 'active':''?>" >
        <a href="route/distributions" class="nav__link">
            <i class="fa fa-home"></i> Distribution
        </a>
        

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'analysis'? 'active':''?>" >
        <a href="route/analysis" class="nav__link">
            <i class="fa fa-chart-line"></i> Analysis
        </a>



     </ul>
    </div>

<?php    
}else{
    ?>
    <div class="navigation box">
     <ul class=" list-group navigation--list">
        <li class="list-group-item closenavigation d-none"><span  onclick="closeNavigation(event)"><i class="fa fa-close"></i></span></li>
        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'home'? 'active':''?>" >
        <a href="route/home" class="nav__link">
            <i class="fa fa-home"></i> Home
        </a>
        </li>
        <li class="list-group-item nav--item dropdown-sticky">
            <div class="dropdown">
                <a> Production </a>
            </div> 
            <ul class=" list-group submenu--list">
                
                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'production'? 'active':''?> ">
                <a href="route/production" class="submenu-link link"><i class="link-anchor fa fa-industry"></i> Pack Production</a>
                </li>

                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'autoclaving'? 'active':''?> ">
                <a href="route/autoclaving" class="submenu-link link"><i class="link-anchor fa fa-oven"></i> Autoclaving</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'airtightgrading'? 'active':''?> ">
                <a href="route/airtightgrading" class="submenu-link link"><i class="link-anchor fa fa-check"></i> Airtight grading</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'storeroom'? 'active':''?> ">
                <a href="route/storeroom" class="submenu-link link"><i class="link-anchor fa fa-warehouse"></i> Storeroom</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'priorinoculation'? 'active':''?> ">
                <a href="route/priorinoculation" class="submenu-link link"><i class="link-anchor fa fa-syringe"></i> Prior Inoculation</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'theatre'? 'active':''?> ">
                <a href="route/theatre" class="submenu-link link"><i class="link-anchor fa fa-flask"></i> Theatre</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'incubation'? 'active':''?> ">
                <a href="route/incubation" class="submenu-link link"><i class="link-anchor fa fa-sprout"></i> Incubation</a>
                </li>


                <li class="list-group-item submenu--item  <?php echo $uriDecode[2] == 'coldroom'? 'active':''?> ">
                <a href="route/coldroom" class="submenu-link link"><i class="link-anchor fa fa-snowflake"></i></i> Coldroom</a>
                </li>


            </ul>

        </li>

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'inventory'? 'active':''?>" >
        <a href="route/inventory" class="nav__link">
            <i class="fa fa-boxes"></i> Inventory
        </a>

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'distributions'? 'active':''?>" >
        <a href="route/distributions" class="nav__link">
            <i class="fa fa-home"></i> Distribution
        </a>
        

        <li class="list-group-item nav--item <?php echo $uriDecode[2] == 'analysis'? 'active':''?>" >
        <a href="route/analysis" class="nav__link">
            <i class="fa fa-chart-line"></i> Analysis
        </a>



     </ul>
    </div>
    <?php
}