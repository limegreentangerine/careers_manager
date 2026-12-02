<?php
/**
 * @var \CareersManager\Entity\Job $job
 * @var string                     $backUrl
 */

use CareersManager\Enum\Apply;

?>

<section class="careers-manager__job-list--detail">
    <div class="container">
        <div class="row g-3 justify-content-between">
            <div class="col-12 col-lg-4">
                <div class="careers-manager__job-list--sticky">
                    <p><a href="<?php echo $backUrl; ?>">Back to results</a></p>
                    <h1 class="careers-manager__job-list--detail--title"><?php echo $job->getTitle(); ?></h1>

                    <ul>
                        <?php if ($job->getDepartment()) { ?>
                            <li><?php echo $job->getDepartmentName(); ?></li>
                        <?php } ?>

                        <?php if ($job->getLocation()) { ?>
                            <li><?php echo $job->getLocationName(); ?></li>
                        <?php } ?>
                    </ul>

                    <?php if ($job->getApplyMethod() === Apply::EMAIL) { ?>
                        <a href="<?php echo t('mailto:%s', $job->getApplyEmail()); ?>" class="btn btn-primary">Apply now</a>
                    <?php } else { ?>
                        <a href="<?php echo $job->getApplyLink(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Apply now</a>
                    <?php } ?>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <?php if ($job->getSummary() !== '') { ?>
                    <div class="careers-manager__job-list--detail--summary"><?php echo $job->getSummary(); ?></div>
                <?php } ?>

                <?php if ($job->getDescription() !== '') { ?>
                    <div class="careers-manager__job-list--detail--description"><?php echo $job->getDescription(); ?></div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
