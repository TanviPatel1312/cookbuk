<?php $__env->startSection('content'); ?>


			
               <div class="video-block section-padding">
                  <div class="row">
                 		<div class="col-md-12">
                        <div class="main-title">
                           <div class="btn-group float-right right-action">
                               
                               
                           </div>
                           <h4>History</h4>
                        </div>
                     </div>  
                     <div class="col-md-12"> 
                     
                      <div class="row" id="gifterstabs" >
                    <div class="col-lg-12">
                        
                      <div class="single-channel-nav">
                    
                    	<div class="row" style="border-bottom:1px solid #ccc; ">
                        <div class="col-12" >
                      <ul class="navbar navbar-light nav  " id="myTab" role="tablist">
                          <li class="nav-item">
                            <a class="nav-link active" id="gemthisstream-tab" data-toggle="tab" href="#gemthisstream" role="tab" aria-controls="gemthisstream" aria-selected="true">
                               
                            <span class="tabtxt">Today</span></a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="gemthisweek-tab" data-toggle="tab" href="#gemthisweek" role="tab" aria-controls="gemthisweek" aria-selected="false">
                               
                            <span class="tabtxt">This Week</span></a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="gemalltimes-tab" data-toggle="tab" href="#gemalltimes" role="tab" aria-controls="gemalltimes" aria-selected="false">
                              
                            <span class="tabtxt">All Time</span></a>
                          </li>
                           
                        </ul>
                        
                        </div>
                        
                         
                        </div>
                        
                        <div class="tab-content" id="myTabContent">
                        
                        
                          <div class="tab-pane fade show active" id="gemthisstream" role="tabpanel" aria-labelledby="gemthisstream-tab">
                          <h5>Today</h5>
                           
                           	<div class="gifters-list" id="this-stream-gifter-list"> 
                             
                            
                            <?php foreach ($this_stream as  $data){?>
                            <div class="row item chat-msg-sec"> 
												 
                            <div class="Chat-left" style="padding: 0">
                             <a target="_blank" href="javascript:void(0)">
                                <img class="chat_img" src="<?php echo $data['userinfo']['pic'];?>" alt="<?php echo $data['userinfo']['name'];?>">
                            </a>
                             </div>
                             <div class="message Chat-right">
                                <h5><?php echo $data['userinfo']['name'];?></h5>
                                <div class="loc"><?php echo $data['userinfo']['location'];?> </div>
                              
                             </div>
                             <div class="clearfix"></div>
                             </div>
                            
                            
                            <?php }?>
                            
                             </div>
                           
                           
                           
                           
                          </div><!-- tab #gemthisstream-->
                          
                         
                          
                          
                          <div class="tab-pane fade" id="gemthisweek" role="tabpanel" aria-labelledby="gemthisweek-tab">
                           <h5>This Week</h5>
                          <div class="gifters-list" id="this-week-gifter-list">
                           
                           <?php foreach ($this_week as  $data){?>
                            <div class="row item chat-msg-sec"> 
												 
                            <div class="Chat-left" style="padding: 0">
                             <a target="_blank" href="javascript:void(0)">
                                <img class="chat_img" src="<?php echo $data['userinfo']['pic'];?>" alt="<?php echo $data['userinfo']['name'];?>">
                            </a>
                             </div>
                             <div class="message Chat-right">
                                <h5><?php echo $data['userinfo']['name'];?></h5>
                                <div class="loc"><?php echo $data['userinfo']['location'];?> </div>
                              
                             </div>
                             <div class="clearfix"></div>
                             </div>
                            
                            
                            <?php }?>
                            
                           
                          </div>
                          </div><!-- tab #gemthisweek-->
                          
                          
                          <div class="tab-pane fade" id="gemalltimes" role="tabpanel" aria-labelledby="gemalltimes-tab">
                         	<h5>All Time</h5>
                        	<div class="gifters-list" id="all_time-gifter-list">
                             <?php foreach ($all_time as  $data){?>
                            <div class="row item chat-msg-sec"> 
												 
                            <div class="Chat-left" style="padding: 0">
                             <a target="_blank" href="javascript:void(0)">
                                <img class="chat_img" src="<?php echo $data['userinfo']['pic'];?>" alt="<?php echo $data['userinfo']['name'];?>">
                            </a>
                             </div>
                             <div class="message Chat-right">
                                <h5><?php echo $data['userinfo']['name'];?></h5>
                                <div class="loc"><?php echo $data['userinfo']['location'];?> </div>
                              
                             </div>
                             <div class="clearfix"></div>
                             </div>
                            
                            
                            <?php }?>
                            
                            </div>
                          </div><!-- tab #gemalltimes-->
                          
                          
                        </div> <!-- #myTabContent--> 
   
                </div><!--#single-channel-nav-->        
                        
                        
                   </div>     
                        
                         
            
              <!-- container-->  
                	
                    </div>
                     
                     
                       
                      
					</div> 
                      
                  </div>
                  
               </div>
            


<style type="text/css">
											.message  img{ height:20px }
											.gifters-list{ min-height:400px; height:400px}
											.gifters-list .Chat-left .counter { width: 28px;
																		line-height: 28px;
																		display: inline-block;
																		text-align: center;
																		border-radius:40px;
																		background:#EEE;
																		text-align:center;
																		}
											.gifters-list .Chat-right {   margin-left:10px}	
											.gifters-list .Chat-right .gem {  padding:2px 5px; border-radius:10px;line-height: 10px;}	
											#gifterstabs .gifters-list{ font-size:10px}
											#gifterstabs .gifters-list .Chat-right h5 {   font-size:12px; margin-bottom:1px; font-weight:bold}							
											#gifterstabs{ }
											#gifterstabs  .single-channel-nav { width:100%; padding-top:4px}
											#gifterstabs .tab-pane { padding-top:10px}
											#gifterstabs .tab-pane h5 { margin-bottom:10px}
											#gifterstabs  .single-channel-nav .nav-link{ margin:0px; padding:0px !important; min-width:80px}
											/*#gifterstabs .single-channel-nav .navbar { border-bottom:1px solid #CCC}*/
											#gifterstabs .nav-item .nav-link.active{ border-bottom:2px solid #03F}
											.gifters-list { max-height:600px; overflow:auto}
											.gifters-list .row {  padding-left:20px}
											.boder-b-grey{border-bottom:1px solid #ccc}
											.salesheader{ font-size:14px; color:#444 ; margin-bottom:5px ;border-bottom: 1px solid #1755de ; font-weight:bold}
											.saleitem { width:100%;  background:#4c66ee; position:relative; padding:10px; margin-bottom:20px; text-align:center}
												.saleitem .plan{ color:#FFFFFF; background:#24bb0c; padding:2px 5px; 
												display:block; border-radius:20px; text-align:center}
												.saleitem .offer{ background:#24bb0c}
												.saleitem .offer20{ background:#24bb0c}
												.saleitem .offer30{ background:#e64b09}
												.saleitem .offer40{ background:#c62f2f}
												.saleitem .points{ font-size:26px; color:#FFF }
												.saleitem .price{ font-size:12px; color:#FFF; }
												.saleitem p { margin-bottom:5px}
											.gem-color{ color:#06C}
											.gem-count{ color:#333}
											.tabtxt{ color:#666;  font-size:10px; font-weight:bold}
											
											#diamond_points{   background:#06F; border-radius:10px; color:#FFF;
												font-size:10px; padding:2px 5px;	
											}
											#viewer_points{   background:url('<?php echo e(asset('video-streaming/img/bg-g.png')); ?>') repeat ; border-radius:10px; color:#FFF;
												font-size:10px; padding:2px 5px;	
											}
											
											
											.videotop-container{ position:absolute; height:20px; z-index:9; 
											 padding:5px;	width:100%}
											#streamerpoints{}
											.giftimg { width:50px; height:50px}
											.flyicons{ margin:5px; height:70px; width: 70px; display:inline-block; 
											overflow:hidden; text-align:center; margin-bottom:10px }
											 
											 .flyicons p span.point-ico,.point-ico{color:#F90}
											.flyicons p span {color:#222; font-weight:bold; font-size:10px}
											#gifts_cintainer{position: absolute; min-width:300px; width: 95%; 
												bottom: 0; text-align: left;  right:8px;
												
												/*background:url('<?php echo e(asset('video-streaming/img/bg-g.png')); ?>') repeat ;*/
												background-color:#b8b2b2;
												}
											.gift-inner{
													/*margin-top:-10px;
													overflow:auto;*/
													/*min-height:120px;*/
													/*background:url('<?php echo e(asset('video-streaming/img/bg-g.png')); ?>') repeat ;*/
													}
											
											#chatcontroll{bottom:0px; right:8px}
											.chat-header{ font-size:2em; margin-bottom:20px; color:#1755de  }
											.item { margin-bottom:10px; width:80%}
											.item .chat_img{ width:42px; padding-left:4px; border-radius:50px}
											.chat_box_scroll{ max-height:280px; overflow:auto; padding-left:10px; }
											
											#chat-controlls-container{ position:relative}
											@media (max-width: 575.98px) {
												#chat-controlls-container{ position:absolute;bottom: 0;
												width: 100%;}
												#chatcontroll{bottom:-32px; right:0px}
											}
                                            </style>



 

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>