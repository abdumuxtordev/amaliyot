<template>
    <Page Title="">
        <div class="row">
            <BasicTable :Th="[$t('No'), $t('name'), $t('room'), $t('science_id'), $t('teacher_id'), $t('time'), $t('days'), $t('Settings')]"  :Title="$t('Guruhs')" Col="col-lg-12">
                <template v-slot:inputs>
                    <DefaultInput Class="col-lg-3 col-sm-2 search_input" Label="" Name="name" Type="text" Pholder="Search..." @onInput="search($event)" />
                    <DefaultSelect Label="" Class="col-lg-2 col-sm-2" @onInput="this.paginateCount = $event, this.indexPaginates()">
                        <option value="10" selected>{{ $t('NumberDownloads') }}</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </DefaultSelect>
                </template>
                <template v-slot:buttons>
                    <PrimaryBtn v-if="counterStore.hasRole('Guruhs-create')" role="button" data-bs-toggle="modal" data-bs-target="#guruhCreate">{{ $t('Create') }}</PrimaryBtn>
                </template>
                <tr v-for="(item, i) in items">
                    <td>{{ ((current_page - 1) * paginateCount) +  i + 1 }}</td>
                    <td>{{ item.name }}</td>
						<td>{{ item.room }}</td>
						<td>{{ item.science_id }}</td>
						<td>{{ item.teacher_id }}</td>
						<td>{{ item.time }}</td>
						<td>{{ item.days }}</td>
                    <td>
                        <PrimaryIconBtn v-if="counterStore.hasRole('Guruhs-update')" @click="this.item = item" Icon="bx bx-edit-alt" Modal="guruhUpdate"/>
                        <PrimaryIconBtn @click="this.router.push({path:'/admin/Guruhs/show', query:{id: item.id}})" Icon="bx bx-show"/>
                        <PrimaryIconBtn v-if="counterStore.hasRole('Guruhs-delete')" @click="this.delete(item.id)" class="bg-danger border-danger" Icon="bx bx-trash-alt"/>
                    </td>
                </tr>
                <Paginate Cols="5" v-if="last_page != 1" :currentPage="this.current_page" :totalPages="this.last_page" @changePage="indexPaginates($event)" />
                <GrowingLoader v-if="loader" Cols="5"/>
            </BasicTable>
        </div>
        <Update :Item="item" @onUpdate="indexPaginates(this.current_page)" />
        <Create @onCreate="indexPaginates(this.current_page)" />
    </Page>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import {ApiError} from "@/helpers/Config.js";
import {Alert} from "@/helpers/Config.js";
import {useConterStore} from "@/store/counter.js";
import BasicTable from "@/components/all/BasicTable.vue";
import {guruhs, guruhCreate, guruhSearch, guruhUpdate, guruhShow, guruhDelete, guruhPaginates, guruhActives, guruhOrderBys} from "@/helpers/api.js";
import GrowingLoader from "@/components/all/GrowingLoader.vue";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import PrimaryIconBtn from "@/components/all/PrimaryIconBtn.vue";
import ModalCentered from "@/components/all/ModalCentered.vue";
import Update from "./update.vue";
import Create from "./create.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import Paginate from "@/components/all/Paginate.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";

export default {
    components: {
        DefaultSelect,
        Paginate,
        DefaultInput,
        PrimaryBtn,
        ModalCentered,
        PrimaryIconBtn,
        PrimaryButton,
        GrowingLoader,
        BasicTable,
        Page,
        Update,
        Create
    },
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
            column: 'id',
            type: 'desc',
            errors: [],
            loader: false,
        };
    },
    methods: {
        async index() {
            try {
                const response = await guruhs();
                this.items = response.data;
            } catch (error) {
                ApiError(this, error);
            }
        },
        async indexActives() {
            try {
                const response = await guruhActives(this.paginateCount);
                this.items = response.data;
            } catch (error) {
                ApiError(this, error);
            }
        },
        async indexPaginates(page = 1) {
            try {
                this.loader = true;
                const response = await guruhPaginates(this.paginateCount, page);
                this.current_page = response.data.pagination.current_page;
                this.last_page = response.data.pagination.last_page;
                this.items = response.data.items;
                this.loader = false;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
            }
        },
        async orderBys() {
            try {
                const response = await guruhOrderBys(this.column, this.type);
                this.items = response.data;
            } catch (error) {
                ApiError(this, error);
            }
        },
        async show(id) {
            try {
                const response = await guruhShow(id);
                this.item = response.data;
            } catch (error) {
                ApiError(this, error);
            }
        },
        async create() {
            try {
                let data = {};
                const response = await guruhCreate(data);
                if (response.status) {
                    Alert('success', this.$t('create'));
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.$t('formError'));
                return false;
            } catch (error) {
                ApiError(this, error);
                return false;
            }
        },
        async update() {
            try {
                let data = {};
                const response = await guruhUpdate(data);
                if (response.status) {
                    Alert('success', this.$t('update'));
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.$t('formError'));
                return false;
            } catch (error) {
                ApiError(this, error);
                return false;
            }
        },
        async search(text = '') {
            try {
                this.loader = true;
                if (text === '') {
                    this.indexPaginates();
                    return true;
                }
                const response = await guruhSearch(text);
                this.items = response.data;
                this.loader = false;
                if (!response.status) {
                    Alert('error', this.$t('formError'));
                    return false;
                }
                return true;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
                return false;
            }
        },
        async delete(id) {
            try {
                if (!confirm(this.$t('DeleteAlert'))) {
                    return false;
                }
                const response = await guruhDelete(id);
                if (response.status) {
                    this.indexPaginates(this.current_page);
                    Alert('success', this.$t('delete'));
                    return true;
                }
                Alert('error', this.$t('formError'));
                return false;
            } catch (error) {
                ApiError(this, error);
                return false;
            }
        },
    },
    mounted() {
        this.indexPaginates();
    },
};
</script>