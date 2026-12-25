<template>
    <div v-if="article" class="alert alert-primary" role="alert">
        Добавлена новая статья:
        <strong>
            <a :href="`/articles/${article.id}`">{{ article.name }}</a>
        </strong>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        window.Echo.channel('test').listen('.NewArticleEvent', (payload) => {
            this.article = payload.article;
        });
    },
};
</script>
