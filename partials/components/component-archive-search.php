<?php

/**
 * Component: Archive Search
 * Search input para statements y personnel archives
 */
?>

<div class="archive-filters__search">
    <form method="get" action="" class="archive-search-form">
        <div class="archive-search-wrapper">
            <span class="archive-search-icon archive-search-icon--left">
                <?php echo get_svg_icon('search-sm'); ?>
            </span>
            <label for="archive-search" class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">
                Search
            </label>
            <input
                id="archive-search"
                type="search"
                name="search"
                class="archive-filters__search-input font-label-md"
                placeholder="SEARCH"
                autocomplete="off"
                value="<?php echo isset($_GET['search']) ? esc_attr($_GET['search']) : ''; ?>">
            <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                <button type="button" class="archive-search-clear js-archive-search-clear" aria-label="Clear search">
                    <?php echo get_svg_icon('x'); ?>
                </button>
            <?php endif; ?>
            <button type="submit" class="archive-search-icon archive-search-icon--right" aria-label="Submit Search">
                <?php echo get_svg_icon('arrow-right'); ?>
            </button>
        </div>
    </form>
    <script>
        function preventInputError(e){
            const input = document.querySelector('input[name="search"]');
            if(!!input){
                const params = new URLSearchParams(window.location.search);
                input.value = params.get('search') || '';
            }  
        }
        window.addEventListener('pageshow', preventInputError);  
        preventInputError();      
    </script>
</div>