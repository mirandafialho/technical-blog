<script setup>
import { Head, Link } from '@inertiajs/vue3';
defineProps({ post: { type: Object, required: true } });
</script>

<template>
    <Head :title="post.title" />
    <article>
        <time :datetime="post.date">{{ post.date }}</time>
        <h1>{{ post.title }}</h1>
        <!-- HTML is rendered on the server with raw HTML and unsafe links disabled. -->
        <div class="prose" v-html="post.html"></div>
    </article>
    <Link href="/">← Todos os artigos</Link>
</template>
