<div id="sortby">
  <select id="sort-articles" 
      class="cat-select form-select" 
      name="sort-articles"
      onchange="document.location.href=this.options[this.selectedIndex].value;">
    <option value="-1">Sort by</option>
    <option 
        <?php 
          if(isset($_GET['orderby']) && trim($_GET['orderby']) == 'date'
              && isset($_GET['order']) && trim($_GET['order']) == 'DESC'){
            echo 'selected';
          }
        ?>
        value="?orderby=date&order=DESC">
      <?php echo esc_html__('Newest &gt; Oldest', 'ecw'); ?>
    </option>
    <option
        <?php
          if(isset($_GET['orderby']) && trim($_GET['orderby']) == 'date'
              && isset($_GET['order']) && trim($_GET['order']) == 'ASC'){
            echo 'selected';
          }
        ?>
        value="?orderby=date&order=ASC">
      <?php echo esc_html__('Oldest &gt; Newest', 'ecw'); ?>
    </option>
    <option
        <?php
          if(isset($_GET['orderby']) && trim($_GET['orderby']) == 'title'
              && isset($_GET['order']) && trim($_GET['order']) == 'ASC'){
            echo 'selected';
          }
        ?>
        value="?orderby=title&order=ASC">
      <?php echo esc_html__('A - Z', 'ecw'); ?>
    </option>
    <option
        <?php
          if(isset($_GET['orderby']) && trim($_GET['orderby']) == 'title'
              && isset($_GET['order']) && trim($_GET['order']) == 'DESC'){
            echo 'selected';
          }
        ?>
        value="?orderby=title&order=DESC">
      <?php echo esc_html__('Z - A', 'ecw'); ?>
    </option>
  </select>
</div>