<template>
    <Page Title="">
        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">{{ item.name }}</h4>
                        <p class="card-title-desc">
                            <b>Ustoz</b> - {{ item.teacher?.first_name }} {{ item.teacher?.last_name }}
                            <br>
                            <b>Dars kunlari</b> - {{ item.days }}
                        <br>
                             <b>Xona</b> - {{ item.room }}
                        </p>
                        <button
                            type="button"
                            data-bs-toggle="modal" data-bs-target="#groupCreate"
                            class="btn btn-outline-success waves-effect waves-light"
                        >
                            O'qivchi qo'shish
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <Create :group="item" :waitStudents="waitStudents" @onCreate="show()" />

    </Page>
</template>
<script>
import Page from "@/components/layout/Page.vue";
import { ApiError } from "@/helpers/Config.js";
import { Alert } from "@/helpers/Config.js";
import { useConterStore } from "@/store/counter.js";
import { groupShow } from "../../helpers/api";
import Create from "./addStudent.vue";
export default {
    components: { Page , Create},
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            last_page: 1,
            current_page: 1,
            column: "id",
            type: "desc",
            errors: [],
            headers: [],
            loader: false,
            waitStudents:[]
        };
    },
    methods: {
        async show() {
            try {
                this.loader = true;
                const response = await groupShow(this.$route.query.id);
                this.item = response.data;
                this.waitStudents=response.data.waitStudents
                this.loader = false;
            } catch (error) {
                ApiError(this, error);
            }
        },
    },
    mounted() {
        this.show();
    },
};
</script>
<style></style>
