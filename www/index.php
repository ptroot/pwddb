<?php include "topbar.php"; ?>

<div class="layout">
    <!-- Tree Panel -->
    <div class="tree-panel" id='treePanel'>
        <ul>
		<?php include "views/group_tree.php"; ?>
        </ul>
    </div>

    <!-- Detail Panel -->
    <div class="detail-panel" id="detailPanel">
        <p>Select an account from the tree or search above.</p>
    </div>
</div>

<?php include "footer.php"; ?>

