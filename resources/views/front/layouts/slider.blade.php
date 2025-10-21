<div class="tab -scrollable">
    <a class="tab__item" :class="row.customize_id == '{{ substr($TPL['page'], 0, 12) }}' ? 'tab__item--active' : ''" v-for="(row,index) in CategoryList" @click="gotoCategory(row)">
        <span class="text">@{{ row.name }}</span>
    </a>
</div>
<div class="tag-tab -scrollable" v-show="second_tab">
    <a class="tag-tab__item" :class="row.name == CategoryTitle? 'tag-tab__item--active':''" v-for="(row,index) in ary_secondTab" @click="gotoCategoryDetail(row.id)">
        <span class="text">@{{ row.name }}</span>
    </a>
</div>