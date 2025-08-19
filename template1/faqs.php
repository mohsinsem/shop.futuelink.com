<? include "template$THEME/shop-front-header.php";  ?>

<style>
    .panel-group {
        margin-bottom: 20px;
    }
    .panel-group .panel {
        margin-bottom: 0;
        border-radius: 4px;
    }

    .panel-default {
        border-color: #ddd;
    }
    .panel {
        margin-bottom: 20px;
        background-color: #fff;
        border: 1px solid transparent;
        border-radius: 4px;
        -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
        box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
    }
    .panel-group.panel-group-quaternary .panel-heading {
        background-color: #e3f5e2 !important;
    }
    .panel-group .panel-heading {
        padding: 0;
        border-radius: 3px;
    }
    .panel-group .panel {
        margin-bottom: 20px;
        border-radius: 4px;
    }
    .panel-default {
        border-color: #ddd;
    }
    .panel-default>.panel-heading {
        color: #333;
        background-color: #f5f5f5;
        border-color: #ddd;
    }
    .panel-group .panel-heading {
        border-bottom: 0;
    }
    .panel-title {
        margin-top: 0;
        margin-bottom: 0;
        font-size: 16px;
        color: inherit;
    }
   .panel-heading a {
        color: #777777
    }
    .panel-group .panel-heading a {
        display: block;
        padding: 13px 15px;
    }
    .panel-body {
        padding: 15px;
    }
 </style>   
<div role="main" class="main">
    
    <div class="container">
        <h2 style="margin-top: 5%;">Frequently Asked <strong>Questions</strong></h2>
        <div class="row">
            <div class="col-md-12">
				<div class="panel-group panel-group-quaternary" id="accordion">
					<?
                    $z = 0;
                    while($row = $objDBCD14->fetchNextObject($rsFaqs))
                    {
                    ?>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a class="accordion-toggle" aria-expanded="<? if($z == '0') echo 'true'; ?>" data-toggle="collapse" data-parent="#accordion" href="#collapse1<? echo $z;?>">
                                        <? echo stripslashes($row->Question); ?>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapse1<? echo $z;?>" class="accordion-body collapse <? if($z == '0') echo 'in show'; ?>">
                                <div class="panel-body">
                                    <p align="justify"><? echo stripslashes($row->Answer); ?></p>
                                </div>
                            </div>
                        </div>
                    <?
                        $z++;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<? include "template$THEME/shop-front-footer.php"; ?>