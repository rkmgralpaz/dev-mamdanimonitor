(function ($) {
    if (typeof acf !== 'undefined') {

        //--- paths ---//
        var scriptSrc = document.currentScript ? document.currentScript.src : $('script[src*="acf-custom-events"]').attr('src');
        var themePath = scriptSrc.split('/js/acf/')[0];
        var assetsFolder = themePath + '/assets/acf/';
        let noCacheVersion = '0001';

        //-----------------------------------//
        //--- LIST OF COLORS - ACF SELECT ---//
        const listOfColorsACF = {
            $selected: '',
            iconHTML: '<i class="icon-color" style="width: 14px;height: 14px;background:{color};background-repeat:no-repeat;background-size:cover;line-height: 0;display: inline-block;margin-right: 5px;border-radius: 2px;vertical-align: text-top; box-shadow: 0px 0px 0px 1px #444444;"></i>',
            labelRender: function ($dropdown, value) {
                let selectedColor = String(value).split(';');
                selectedColor = selectedColor.length == 2 ? selectedColor[1] : '';
                let $this = $(this);
                let $selection = $dropdown.find('.select2-selection__rendered .acf-selection');
                if ($selection.length) {
                    selectedColor = selectedColor.split('#transparent').join("url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAMAAADXqc3KAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAydpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDkuMC1jMDAxIDc5LmMwMjA0YjJkZWYsIDIwMjMvMDIvMDItMTI6MTQ6MjQgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMDIzIE1hY2ludG9zaCIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo4MjNGMkQ3OURENjQxMUVEOUE0NEQ5NDhBRkUyQTNFRSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDo4MjNGMkQ3QURENjQxMUVEOUE0NEQ5NDhBRkUyQTNFRSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOjgyM0YyRDc3REQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjgyM0YyRDc4REQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+2VO2MQAAAAZQTFRF////zMzMOOqqgwAAABxJREFUeNpiYIQCBiiA84eYBE6BISYxTOIDIMAAeWcBQZW5YTwAAAAASUVORK5CYII=')");
                    selectedColor = selectedColor.split('#multicolor').join("url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAIAAABvFaqvAAAACXBIWXMAAAsTAAALEwEAmpwYAAAFxGlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4gPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgOS4xLWMwMDMgNzkuOTY5MGE4N2ZjLCAyMDI1LzAzLzA2LTIwOjUwOjE2ICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIiB4bWxuczpzdFJlZj0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL3NUeXBlL1Jlc291cmNlUmVmIyIgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIgeG1sbnM6ZGM9Imh0dHA6Ly9wdXJsLm9yZy9kYy9lbGVtZW50cy8xLjEvIiB4bWxuczpwaG90b3Nob3A9Imh0dHA6Ly9ucy5hZG9iZS5jb20vcGhvdG9zaG9wLzEuMC8iIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIwMjMgTWFjaW50b3NoIiB4bXA6Q3JlYXRlRGF0ZT0iMjAyNS0wNS0yOFQxMjozNjoyNC0wMzowMCIgeG1wOk1vZGlmeURhdGU9IjIwMjUtMDUtMjhUMTI6Mzk6MDYtMDM6MDAiIHhtcDpNZXRhZGF0YURhdGU9IjIwMjUtMDUtMjhUMTI6Mzk6MDYtMDM6MDAiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6NjI5YjA0ZTItYjBmMy00OWNhLWI0MzEtYWMzMzA5NmI5N2RlIiB4bXBNTTpEb2N1bWVudElEPSJ4bXAuZGlkOjgyM0YyRDdBREQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIiB4bXBNTTpPcmlnaW5hbERvY3VtZW50SUQ9InhtcC5kaWQ6ODIzRjJEN0FERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiIGRjOmZvcm1hdD0iaW1hZ2UvcG5nIiBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9InhtcC5paWQ6ODIzRjJENzdERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiIHN0UmVmOmRvY3VtZW50SUQ9InhtcC5kaWQ6ODIzRjJENzhERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiLz4gPHhtcE1NOkhpc3Rvcnk+IDxyZGY6U2VxPiA8cmRmOmxpIHN0RXZ0OmFjdGlvbj0ic2F2ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6NjI5YjA0ZTItYjBmMy00OWNhLWI0MzEtYWMzMzA5NmI5N2RlIiBzdEV2dDp3aGVuPSIyMDI1LTA1LTI4VDEyOjM5OjA2LTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjYuNyAoTWFjaW50b3NoKSIgc3RFdnQ6Y2hhbmdlZD0iLyIvPiA8L3JkZjpTZXE+IDwveG1wTU06SGlzdG9yeT4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz5NioqIAAAANklEQVQ4jWN8k5HMQAjwZLMRVMNEUAWRYNSgUYOGp0EsgbyJBBWZXT1IUM3g89qoQaMGDSqDAB8OBPEPWK+AAAAAAElFTkSuQmCC')");
                    let html = this.iconHTML.split('{color}').join(selectedColor);
                    $selection.prepend(html);
                }
            },
            listRender: function () {
                $('.select2-container .select2-results__options li').each(function (i) {
                    let $this = $(this);
                    let id = String($this.data('select2Id')).split('#');
                    let color, html;
                    if (id.length > 1) {
                        if (id[1].indexOf('transparent') !== -1) {
                            color = "url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAMAAADXqc3KAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAydpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDkuMC1jMDAxIDc5LmMwMjA0YjJkZWYsIDIwMjMvMDIvMDItMTI6MTQ6MjQgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMDIzIE1hY2ludG9zaCIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo4MjNGMkQ3OURENjQxMUVEOUE0NEQ5NDhBRkUyQTNFRSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDo4MjNGMkQ3QURENjQxMUVEOUE0NEQ5NDhBRkUyQTNFRSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOjgyM0YyRDc3REQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjgyM0YyRDc4REQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+2VO2MQAAAAZQTFRF////zMzMOOqqgwAAABxJREFUeNpiYIQCBiiA84eYBE6BISYxTOIDIMAAeWcBQZW5YTwAAAAASUVORK5CYII=')";
                        } else if (id[1].indexOf('multicolor') !== -1) {
                            color = "url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAIAAABvFaqvAAAACXBIWXMAAAsTAAALEwEAmpwYAAAFxGlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4gPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgOS4xLWMwMDMgNzkuOTY5MGE4N2ZjLCAyMDI1LzAzLzA2LTIwOjUwOjE2ICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIiB4bWxuczpzdFJlZj0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL3NUeXBlL1Jlc291cmNlUmVmIyIgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIgeG1sbnM6ZGM9Imh0dHA6Ly9wdXJsLm9yZy9kYy9lbGVtZW50cy8xLjEvIiB4bWxuczpwaG90b3Nob3A9Imh0dHA6Ly9ucy5hZG9iZS5jb20vcGhvdG9zaG9wLzEuMC8iIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIwMjMgTWFjaW50b3NoIiB4bXA6Q3JlYXRlRGF0ZT0iMjAyNS0wNS0yOFQxMjozNjoyNC0wMzowMCIgeG1wOk1vZGlmeURhdGU9IjIwMjUtMDUtMjhUMTI6Mzk6MDYtMDM6MDAiIHhtcDpNZXRhZGF0YURhdGU9IjIwMjUtMDUtMjhUMTI6Mzk6MDYtMDM6MDAiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6NjI5YjA0ZTItYjBmMy00OWNhLWI0MzEtYWMzMzA5NmI5N2RlIiB4bXBNTTpEb2N1bWVudElEPSJ4bXAuZGlkOjgyM0YyRDdBREQ2NDExRUQ5QTQ0RDk0OEFGRTJBM0VFIiB4bXBNTTpPcmlnaW5hbERvY3VtZW50SUQ9InhtcC5kaWQ6ODIzRjJEN0FERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiIGRjOmZvcm1hdD0iaW1hZ2UvcG5nIiBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9InhtcC5paWQ6ODIzRjJENzdERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiIHN0UmVmOmRvY3VtZW50SUQ9InhtcC5kaWQ6ODIzRjJENzhERDY0MTFFRDlBNDREOTQ4QUZFMkEzRUUiLz4gPHhtcE1NOkhpc3Rvcnk+IDxyZGY6U2VxPiA8cmRmOmxpIHN0RXZ0OmFjdGlvbj0ic2F2ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6NjI5YjA0ZTItYjBmMy00OWNhLWI0MzEtYWMzMzA5NmI5N2RlIiBzdEV2dDp3aGVuPSIyMDI1LTA1LTI4VDEyOjM5OjA2LTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjYuNyAoTWFjaW50b3NoKSIgc3RFdnQ6Y2hhbmdlZD0iLyIvPiA8L3JkZjpTZXE+IDwveG1wTU06SGlzdG9yeT4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz5NioqIAAAANklEQVQ4jWN8k5HMQAjwZLMRVMNEUAWRYNSgUYOGp0EsgbyJBBWZXT1IUM3g89qoQaMGDSqDAB8OBPEPWK+AAAAAAElFTkSuQmCC')";
                        } else {
                            color = '#' + id[1];
                        }
                        html = listOfColorsACF.iconHTML.split('{color}').join(color);
                        $this.html(html + $this.text());
                    }
                });
            },
            control: function () {
                this.init();
            },
            init: function () {
                let $colorList = $('.acf-field-select.list-of-colors');
                $('body').on("mousedown", '.acf-field-select.list-of-colors', function (e) {
                    listOfColorsACF.$selected = $(this);
                    listOfColorsACF.listRender();
                });

                $colorList.each(function () {
                    let $this = $(this);
                    if (!$this.data('list-color-loaded')) {
                        let val = $this.find('.select2-hidden-accessible').val();
                        if (val) {
                            listOfColorsACF.labelRender($this, val);
                        }
                        $this.click(function () {
                            listOfColorsACF.$selected = $(this);
                            listOfColorsACF.listRender();
                        });
                        $this.on("change", '.select2-hidden-accessible', function (e) {
                            listOfColorsACF.labelRender(listOfColorsACF.$selected, $(this).val());
                        });

                        $this.data('list-color-loaded', true);
                    }
                });

                if (!listOfColorsACF.firstRun && $colorList.length) {
                    listOfColorsACF.firstRun = true;
                    $('body').on('keyup', '.select2-container .select2-dropdown .select2-search__field', function (e) {
                        listOfColorsACF.listRender();
                    });
                }
            }
        }
        //--- LIST OF COLORS - ACF SELECT ---//
        //-----------------------------------//

        //-------------------------------------------//
        //--- ACF FLEXIBLE CONTENT THUMBNAILS ---//
        //-------------------------------------------//
        function initFlexContentThumbnails() {
            var flexThumbTimeout;
            var flexThumbTexts = {};

            // Cargar alt texts
            $.ajax({
                url: assetsFolder + 'acf-flex-content-thumb-alt-texts.json?version=' + noCacheVersion,
                dataType: "text",
                success: function (data) {
                    flexThumbTexts = JSON.parse(data);
                }
            });

            // Agregar estilos CSS
            $('body').append(`
                <style id="flex-content-thumb-preview-style">
                    #flex-content-thumb-preview{
                        position: absolute;
                        left: 0;
                        top: 0;
                        transform: translateX(calc(-100% - 3px));
                        background: rgba(31, 41, 56, 0.8);
                        box-shadow: 0 0 25px rgba(0,0,0,0.4);
                        line-height: 0;                  
                        visibility: hidden;
                        border-radius: 6px;
                        display: flex;
                        flex-direction: column;
                    }
                    #flex-content-thumb-preview.visible{
                        transition-property: opacity, transform;
                        transition-duration: 0.3s;
                        transition-timing-function: cubic-bezier(.08,.57,.54,1.02);
                        transform: translateX(calc(-100% - 3px)) scale(1);
                        visibility: visible;
                        opacity: 1;
                    }
                    #flex-content-thumb-preview img{
                        height: 230px;
                        width: auto;
                    }
                    #flex-content-thumb-preview img.is-square {
                        height: 280px;
                    }
                    #flex-content-thumb-preview img.is-vertical {
                        height: 320px;
                    }
                    #flex-content-thumb-preview .alt-text{
                        padding: 10px;
                        color: #eeeeee;
                        background: #1f2938;
                        border-radius: 0 0 6px 6px;
                        line-height: 1.5em;
                        width: auto;
                    }
                    #flex-content-thumb-preloader{
                        position: absolute;
                        left: 0;
                        top: 0;
                        transform: translateX(calc(-100% - 3px));
                        width: 20px;
                        height: 20px;
                        background-image: url(${assetsFolder}acf-flex-content-thumb-preloader.svg);
                        background-size: contain;
                        visibility: hidden;
                    }
                    #flex-content-thumb-preloader.visible{
                        visibility: visible;
                    }
                </style>
            `);

            var addFlexThumb = function ($el) {
                clearTimeout(flexThumbTimeout);
                $('#flex-content-thumb-preloader').remove();
                $('#flex-content-thumb-preview').remove();

                const layoutName = $el.data('layout').split('_').join('-');
                const thumbName = 'acf-flex-content-thumb-' + layoutName;
                const $parent = $el.parent();
                const $parentParent = $parent.parent();
                const top = $parent.position().top;
                const position = Math.max(0, Math.min($parentParent.outerHeight() - 140, top - 62));
                const thumbAltText = flexThumbTexts[thumbName] ? flexThumbTexts[thumbName] : '';

                const gifImage = assetsFolder + thumbName + '.gif?version=' + noCacheVersion;
                const webpImage = assetsFolder + thumbName + '.webp?version=' + noCacheVersion;
                const jpgImage = assetsFolder + thumbName + '.jpg?version=' + noCacheVersion;

                let html = '<div id="flex-content-thumb-preview" style="top:' + position + 'px"><img /><div class="alt-text">' + thumbAltText + '</div></div>';
                html += '<div id="flex-content-thumb-preloader" style="top:' + (top + 5) + 'px"></div>';
                $parentParent.append(html);

                flexThumbTimeout = setTimeout(function () {
                    $('#flex-content-thumb-preloader').addClass('visible');
                }, 300);

                const tryLoadImage = (url, fallbackUrls = []) => {
                    const img = new Image();
                    img.onload = function () {
                        const ratio = img.naturalWidth / img.naturalHeight;
                        $('#flex-content-thumb-preview img').attr('src', img.src).removeClass('is-vertical is-square');
                        if (ratio < 0.9) {
                            $('#flex-content-thumb-preview img').addClass('is-vertical');
                        } else if (ratio < 1.3) {
                            $('#flex-content-thumb-preview img').addClass('is-square');
                        }

                        $('#flex-content-thumb-preview img').css('aspect-ratio', img.naturalWidth + '/' + img.naturalHeight);
                        $('#flex-content-thumb-preloader').remove();
                        $('#flex-content-thumb-preview').addClass('visible');

                        const $preview = $('#flex-content-thumb-preview');
                        const rect = $preview[0].getBoundingClientRect();
                        if (rect.bottom > window.innerHeight) {
                            const txtH = $preview.find('.alt-text').outerHeight();
                            const repos = Math.min(Math.max(0, position - txtH / 2), $parentParent.outerHeight() - $preview.outerHeight() + 10);
                            $preview.css({ top: repos });
                        }
                    };

                    img.onerror = function () {
                        if (fallbackUrls.length > 0) {
                            const nextUrl = fallbackUrls.shift();
                            tryLoadImage(nextUrl, fallbackUrls);
                        } else {
                            $('#flex-content-thumb-preloader').remove();
                            $('#flex-content-thumb-preview').remove();
                        }
                    };

                    img.src = url;
                };

                tryLoadImage(gifImage, [webpImage, jpgImage]);
            };

            var removeFlexThumb = function () {
                clearTimeout(flexThumbTimeout);
                flexThumbTimeout = setTimeout(function () {
                    $('#flex-content-thumb-preloader').remove();
                    $('#flex-content-thumb-preview').remove();
                }, 100);
            };

            // Event handlers
            $('body').on('mouseover focus', '.acf-tooltip.acf-fc-popup.show-thumbs a', function () {
                removeFlexThumb();
                addFlexThumb($(this));
            }).on('mouseout', '.acf-tooltip.acf-fc-popup.show-thumbs a', function () {
                removeFlexThumb();
            });

            $('body').on('click', '.acf-field-flexible-content.show-thumbs .button-primary', function () {
                if ($(this).parent().parent().parent().parent().hasClass('show-thumbs')) {
                    setTimeout(function () {
                        $('.acf-tooltip.acf-fc-popup').addClass('show-thumbs');
                    }, 10);
                }
            });

            $(window).resize(function () {
                $('.acf-tooltip.acf-fc-popup').remove();
            });
        }
        //--- ACF FLEXIBLE CONTENT THUMBNAILS ---//
        //-------------------------------------------//

        //---------------------------------------------------//
        //--- AUTO-ADD SINGLE LAYOUT IN FLEXIBLE CONTENT ---//
        //---------------------------------------------------//
        function autoAddSingleLayout() {
            // Cuando se hace clic en "Add Layout" de un flexible content
            $('body').on('click', '.acf-field-flexible-content .acf-actions .acf-button', function (e) {
                var $button = $(this);
                var $field = $button.closest('.acf-field-flexible-content');

                // Pequeño delay para esperar a que se renderice el popup
                setTimeout(function () {
                    var $popup = $('.acf-fc-popup');

                    if ($popup.length) {
                        // Contar cuántos layouts hay disponibles
                        var $layoutOptions = $popup.find('a[data-layout]');

                        // Si solo hay 1 layout disponible, hacer click automáticamente
                        if ($layoutOptions.length === 1) {
                            $layoutOptions.first().trigger('click');
                        }
                    }
                }, 50);
            });
        }
        //--- AUTO-ADD SINGLE LAYOUT IN FLEXIBLE CONTENT ---//
        //---------------------------------------------------//

        // Inicializar cuando ACF está listo
        if (typeof acf !== 'undefined') {
            acf.add_action('ready', function () {
                listOfColorsACF.control();
                initFlexContentThumbnails();
                autoAddSingleLayout();
                initPostObjectTypeLabels();
            });
        }

        //---------------------------------------------------//
        //--- POST OBJECT TYPE LABELS STYLING ---//
        //---------------------------------------------------//
        function initPostObjectTypeLabels() {
            // Style type labels in Post Object fields for new-yorkers posts
            // Matches pattern: "Post Title (Type)" and wraps (Type) in styled span

            const styleTypeLabel = function (element) {
                const text = element.textContent || element.innerText || '';

                // Skip if already processed or no text
                if (element.dataset.typeLabelStyled || !text.trim()) return;

                // Match pattern: "Title (Video)" or "Title (Image)" or "Title (Text)"
                const match = text.match(/^(.+)\s+\((Video|Image|Text|—)\)$/);

                if (match) {
                    const title = match[1];
                    const type = match[2];
                    element.innerHTML = title + ' <span style="color:#8c8f94;">(' + type + ')</span>';
                    element.dataset.typeLabelStyled = 'true';
                }
            };

            const styleAllLabels = function () {
                // Style selected values
                document.querySelectorAll('.acf-selection').forEach(styleTypeLabel);
                // Style dropdown options
                document.querySelectorAll('.select2-results__option').forEach(styleTypeLabel);
            };

            // Initial styling
            styleAllLabels();

            // Use MutationObserver to detect when Select2 adds new options
            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1) { // Element node
                            // Check if it's a select2 result container or option
                            if (node.classList && (
                                node.classList.contains('select2-results') ||
                                node.classList.contains('select2-results__option') ||
                                node.classList.contains('acf-selection')
                            )) {
                                setTimeout(styleAllLabels, 10);
                            }
                            // Also check children
                            const options = node.querySelectorAll('.select2-results__option, .acf-selection');
                            if (options.length > 0) {
                                setTimeout(styleAllLabels, 10);
                            }
                        }
                    });
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });

            // Also listen for select2 events as backup
            $(document).on('select2:open select2:select', function () {
                setTimeout(styleAllLabels, 100);
            });

            // Re-style on ACF field changes
            acf.add_action('append', function () {
                setTimeout(styleAllLabels, 100);
            });
        }
        //--- POST OBJECT TYPE LABELS STYLING ---//
        //---------------------------------------------------//


    }
})(jQuery);
