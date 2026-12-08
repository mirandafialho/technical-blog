<script setup>
import { Head, Link } from '@inertiajs/vue3';
defineProps({ posts: { type: Array, required: true } });
</script>

<template>
    <Head title="Blog" />
    <p class="eyebrow">Notas de desenvolvimento</p>
    <h1>Escrevendo sobre o que construo.</h1>
    <p class="intro">Laravel, Vue, IA e os detalhes que fazem diferença quando o código vai pra produção.</p>
    <section aria-labelledby="posts">
        <h2 id="posts">Artigos</h2>
        <p v-if="!posts.length">O primeiro artigo ainda está no forno.</p>
        <ul v-else class="posts">
            <li v-for="post in posts" :key="post.slug">
                <time :datetime="post.date">{{ post.date }}</time>
                <Link :href="`/artigos/${post.slug}`">{{ post.title }}</Link>
            </li>
        </ul>
    </section>
</template>
