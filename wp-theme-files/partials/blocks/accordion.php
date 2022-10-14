<?php if(have_rows('accordion_items')): ?>
  <div id="ecw-accordion" class="accordion">
    <?php $i = 0; while(have_rows('accordion_items')): the_row(); ?>
      <div class="accordion-item">
        <h3 id="heading-<?php echo $i; ?>" class="accordion-header">
          <button class="btn-accordion collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#content-<?php echo $i; ?>"
              aria-expanded="false"
              aria-controls="#content-<?php echo $i; ?>">
            <?php the_sub_field('accordion_heading'); ?>
            <svg class="icon-accordion-toggle">
              <use xlink:href="#icon-close" />
            </svg>
          </button>
        </h3>
        <div id="content-<?php echo $i; ?>" 
            class="accordion-collapse collapse" 
            aria-labelledby="heading-<?php echo $i; ?>" 
            data-bs-parent="#ecw-accordion">
          <div class="accordion-body">
            <?php the_sub_field('accordion_content'); ?>
          </div>
        </div>
      </div>
    <?php $i++; endwhile; ?>
  </div>
<?php endif; ?>