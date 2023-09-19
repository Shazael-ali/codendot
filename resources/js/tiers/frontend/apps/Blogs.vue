<script lang="ts" setup>
import { ref } from 'vue';
import { api } from '@/lib/api';
import Button from '@/components/Button.vue';

const blogs = ref<any[]>([]);
const isThereMore = ref<boolean>(false);
const buttonEltload = ref<any>(null)

let numPage = 1;

const fetchBlogs = (initialOffset: number, data: any = null) => {
    numPage = initialOffset;
    api().get(`/blogs/${numPage}`).then(({ data }: any) => {
        blogs.value = data.blogs;
        isThereMore.value = data.isThereMore;
    });
};

const loadMore = () => {
    numPage = numPage + 1;
    buttonEltload.value.start()

    api().get(`/blogs/${numPage}`).then(({ data }: any) => {
        blogs.value = [...blogs.value, ...data.blogs];
        isThereMore.value = data.isThereMore;
        buttonEltload.value.stop()

    });
};
fetchBlogs(1);

</script>
<template>
    <template v-if="Array.isArray(blogs) && blogs?.length > 0">
        <div class="row">
            <div v-for="(blog, i) in blogs" :key="i" class="col col-12 col-md-6 col-lg-4" data-aos="fade-up">
                <a :href="blog.url" class="cont">
                    <div class="img">
                        <img :src="blog.attrs.blog_image.url" alt="CND">
                    </div>
                    <div class="tags">
                        <span v-for="(tag, j) in blog.attrs.tags" :key="j">{{ tag.name }}</span>
                    </div>
                    <h2>{{ blog.local.title }}</h2>
                    <div class="feet">
                        <p>by
                            <b>Codendot</b>
                        </p>
                        <p>{{ blog.attrs.date }}</p>
                    </div>
                </a>
            </div>
        </div>
        <template v-if="isThereMore">
            <Button type="button" ref="buttonEltload" :text="'More Articles'" @click.prevent="loadMore()"
                data-aos="fade"></Button>
        </template>
    </template>
</template>