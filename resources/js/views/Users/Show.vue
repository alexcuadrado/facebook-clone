<template>
    <div>
        <div class="w-100 h-64 overflow-hidden">
            <img src="https://i.natgeofe.com/n/2a832501-483e-422f-985c-0e93757b7d84/6.jpg"
            alt="user background image" class="object-cover w-full">
        </div>
    </div>
</template>

<script>
export default {
    name: 'Show',
    data: () => {
        return {
            user: null,
            loading: true,
        }
    },
    mounted() {
        axios.get('/api/users/' + this.$route.params.userId)
            .then(res => {
                this.user = res.data;
            })
            .catch(err => {
                console.log(err);
            })
            .finally(() => {
                this.loading = false;
            });

        axios.get('/api/posts/' + this.$route.params.userId)
            .then(res => {
                this.user = res.data;
            })
            .catch(err => {
                console.log(err);
            })
            .finally(() => {
                this.loading = false;
            });
    }
}
</script>

<style>

</style>