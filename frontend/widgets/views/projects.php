<?php

/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 09/04/2020
 * Time: 10:08 AM
 */

use cnd\cms\models\activerecords\Category;
use frontend\widgets\Heading;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;
use yii\web\View;

$id = Inflector::slug($this->context->title);
?>
<div class="projects" id="<?= $id ?>-projects">
    <div class="container">
        <?php
        try {
            echo Heading::widget(['title' => $this->context->title]);
        } catch (\Throwable $t) {
        }
        ?>
        <ul class="categories-filter" id="<?= $id ?>-categories"></ul>
        <div class="row" id="<?= $id ?>"></div>
        <div class="loader" id="<?= $id ?>-loader">
            Loading <?= $this->context->title ?>...
        </div>
        <ul class="pagination" id="<?= $id ?>-pagination"></ul>
    </div>
</div>
<?php
$categoryId = $this->context->categoryId;
$var = str_replace('-', '_', $id);
$ready = <<< JS
{$var}_fetch();
$('#{$id}-pagination').on('click','a', function(e){
    e.preventDefault();
    {$var}_page = parseInt($(this).data('page'));
    {$var}_fetch();
});
$('#{$id}-categories').on('click', 'a', function(e){
    e.preventDefault();
    {$var}_subCategory = parseInt($(this).data('id'));
    {$var}_page = 1;
    {$var}_fetch();
});
JS;
$script = <<< JS
let {$var}_page = 1;
let {$var}_perPage = 6;
let {$var}_total = 1;
let {$var}_paginationShow = 5;
let {$var}_subCategory = 0;
let {$var}_loading = new Proxy({value: false}, {
    set: function(target, key, value){
        target[key] = value;
        {$var}_loader(value);
        return true;
    }
});
function {$var}_fetch(){
    {$var}_loading.value = true;
    contentsByCategory('{$categoryId}', {$var}_subCategory, {$var}_page, {$var}_perPage).then((data) => {
        {$var}_total = parseInt(data.count);
        // render Contents
        const contents = [];
        data.contents.forEach( model => {
            contents.push( `
                <div class="col-md-4 project-wrapper">
                    <div class="project">
                        <a href="cms/content/index?id=\${model.id}" class="cover" style="background-image:url(\${model.cover})"></a>
                    </div>
                </div>
            `);
        });
        $('#{$id}').html(contents.join(''));
        // render Categories
        const categories = [];
        data.categories.sort((a,b) => a.name >= b.name ? 1 : -1);
        data.categories.forEach(model => {
            categories.push(`
                <li>
                    <a href="#" data-id="\${model.id}" class="\${[model.id].includes({$var}_subCategory)?'active':''}">\${model.name}</a>
                </li>
            `);
        });
        if(categories.length > 0){
            categories.unshift(`
                <li>
                    <a href="#" data-id="0" class="\${{$var}_subCategory === 0?'active':''}">All</a>
                </li>
            `);
            $('#{$id}-categories').html(categories.join(''));
        }else{
            $('#{$id}-categories').remove();
        }
        {$var}_loading.value = false;
        // render pagination
        const numbers = generateItems({$var}_page, {$var}_perPage, {$var}_total, {$var}_paginationShow);
        const pages = [];
        numbers.forEach(page => {
            pages.push(`
                <li class="page page-\${page} \${{$var}_page === page?'active':''}">
                    <a href="#" data-page="\${page}">\${page}</a>
                </li>
            `);
        })
        if(pages.length > 1){
            $('#{$id}-pagination').html(pages.join('')).show();
        }else{
            $('#{$id}-pagination').hide();
        }
        $('#{$id}-pagination').width($('#{$id}-pagination').width());
        $('#{$id}-loader').height($('#{$id}-projects .row').height());
    }).catch(msg => {
        console.log("ERROR : ", msg);
        {$var}_loading.value = false;
    })
}
function {$var}_loader(loading){
    if(loading){
        $('#{$id}').hide();
        //$('#{$id}-categories').hide();
        $('#{$id}-loader').show();
    }else{
        $('#{$id}').show();
        //$('#{$id}-categories').show();
        $('#{$id}-loader').hide();
    }
}
JS;
$this->registerJs($ready);
$this->registerJs($script, View::POS_END);
