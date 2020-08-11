<div class="wrap">
    <h1 class="wp-heading-inline">
        <?php
            echo esc_html(get_admin_page_title());
        ?>
    </h1>
    
    <!-- <a href="https://ays-pro.com/wordpress/secure-copy-content-protection/" target="_blank"><button class="disabled-button" style="float: right; margin-right: 5px;" title="<?php // echo __('This property available only in PRO version', $this->plugin_name);?>" ><?php // echo __('Export', $this->plugin_name);?></button></a> -->
    <div class="nav-tab-wrapper">
        <a href="#tab1" class="nav-tab nav-tab-active"><?= __('Results', $this->plugin_name); ?></a>
        <!-- <a href="#tab2" class="nav-tab"><?php // echo __('Statistics', $this->plugin_name); ?></a> -->
    </div>
    <div id="tab1" class="ays-poll-tab-content ays-poll-tab-content-active">
        <div id="poststuff">
            <div id="post-body" class="metabox-holder">
                <div id="post-body-content">
                    <div class="meta-box-sortables ui-sortable">
                        <form method="post">
                            <?php                            
                                $this->results_obj->prepare_items();
                                $this->results_obj->display();
                                $this->results_obj->mark_as_read();
                            ?>
                        </form>
                    </div>
                </div>
            </div>
            <br class="clear">
        </div>
    </div>

    <!-- <div id="tab2" class="ays-poll-tab-content" >
        <a href="https://ays-pro.com/index.php/wordpress/poll-maker/" target="_blank" title="<?php // echo __('This property available only in PRO version', $this->plugin_name);?>">
            <img src="<?php // echo plugins_url() . '/secure-copy-content-protection/admin/images/chart_screen.png';?>" alt="Statistics" style="opacity: 0.5; width:100%" >
        </a>
    </div> -->
</div>
