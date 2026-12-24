<style type="text/css">
    .dfTable th, .dfTable td {
        text-align: center;
        vertical-align: middle;
    }

    .dfTable td {
        padding: 2px;
    }

    .data tr:nth-child(odd) td {
        color: #2FA4E7;
    }

    .data tr:nth-child(even) td {
        text-align: right;
    }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-calendar"></i><?= lang('daily_sales'); ?></h2>

         <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" id="pdf" class="tip" title="<?= lang('download_pdf') ?>"><i
                            class="icon fa fa-file-pdf-o"></i></a></li>
                <li class="dropdown"><a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>"><i
                            class="icon fa fa-file-excel-o"></i></a></li>
                <li class="dropdown"><a href="#" id="image" class="tip" title="<?= lang('save_image') ?>"><i
                            class="icon fa fa-file-picture-o"></i></a></li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang("reports_calendar_text") ?></p>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped dfTable reports-table">
                         <thead>
                         <?php 
                          switch ($month) {
case 01:
    $monthly = 'Janaury';
    break;
case 02:
    $monthly = 'February';
    break;

case 03:
    $monthly = 'March';
    break;
case 04:
    $monthly = 'April';
    break;
case 05:
    $monthly = 'May';
    break;
case 06:
    $monthly = 'June';
    break;
case 07:
    $monthly = 'July';
    break;
case 8:
    $monthly = 'August';
    break;
case 9:
    $monthly = 'September';
    break;
case 10:
    $monthly = 'October';
    break;
case 11:
    $monthly = 'November';
    break;
case 12:
    $monthly = 'December';
    break; 


}
                         ?>

 <tr class="year_roller">
                        
                        <?php   
                            
                              if($month<=12 && $month>0)
                               {
                               //echo $month;
                                
                               if($month>=11)
                               { ?>
                                   <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month - 1; ?>">&lt;&lt;</a></th>     
                              <?php  }else{ ?>
 <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month - 1; ?>">&lt;&lt;</a></th> 
                              <?php } 
                            

                        
                            if($month >=9)
                               { ?>
                            <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month + 1; ?>">&gt;&gt;</a></th> <?php } else { 

                                ?>
                       <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month + 1; ?>">&gt;&gt;</a></th>
                   <?php }

                   }
                   else if($month<=0 )
                   {
                    //echo $month;
                     $month =13;
                     $year=$year - 1;   
                               if($month>=11)
                               { ?>
                                   <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month - 1; ?>">&lt;&lt;</a></th>     
                              <?php  }else{ ?>
 <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month - 1; ?>">&lt;&lt;</a></th> 
                              <?php } 
                            

                        
                            if($month >=9)
                               { ?>
                            <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month + 1; ?>">&gt;&gt;</a></th> <?php } else { 

                                ?>
                       <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month + 1; ?>">&gt;&gt;</a></th>
                   <?php }
                    




                   }

                   else 
                   {
                    
                     $month =00;
                     $year=$year + 1;   
                               if($month>=11)
                               { ?>
                                   <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month - 1; ?>">&lt;&lt;</a></th>     
                              <?php  }else{ ?>
 <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month - 1; ?>">&lt;&lt;</a></th> 
                              <?php } 
                            

                        
                            if($month >=9)
                               { ?>
                            <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/<?php echo $month + 1; ?>">&gt;&gt;</a></th> <?php } else { 

                                ?>
                       <th colspan="3"> <?php echo $monthly.' '.$year ?></th>
                            <th><a class="white" href="reports/daily_sales2/<?php echo $year; ?>/0<?php echo $month + 1; ?>">&gt;&gt;</a></th>
                   <?php }
                    




                   }

                    ?>


                        </tr>
                        
                            <?php
                            $discount=0;
                            $total=0;
                            if (!empty($sales)) 
                            {     
                              //$this->sma->print_arrays($sales);
                                  foreach ($sales as $value) 
                                  {
                                   echo "<tr>
                                         <td >" . $value->date. "</td>
                                         <td >" . $value->day. " </td>
										  <td >" . $value->BillStart. " TO " . $value->BillEnd." </td>
                                         <td style='text-align: right !important;'> " . $this->sma->formatMoney($value->discount) . "</td>
                                         <td style='text-align: right !important;'>" . $this->sma->formatMoney($value->total) . "
                                         </td></tr>";
                                         $discount=$discount + $value->discount;

                                        $total=$total +$value->total;

                                }
                                if(isset($discount ) && isset($total))
                                 {
                                    echo "<tr><td >Date</td><td >Day </td><td >Bill </td><td class='bold' style='text-align: right !important;'>".$this->sma->formatMoney($discount)."</td><td  class='bold' style='text-align: right !important;'>".$this->sma->formatMoney($total)."</td></tr>";
                                         
                                 }   
                               
                            } else {
                                
                            }
                            ?>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#pdf').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/daily_sales/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/daily_sales/0/xls/?v=1'.$v)?>";
            return false;
        });
        $('#image').click(function (event) {
            event.preventDefault();
            html2canvas($('.box'), {
                onrendered: function (canvas) {
                    var img = canvas.toDataURL()
                    window.open(img);
                }
            });
            return false;
        });
    });
</script>
