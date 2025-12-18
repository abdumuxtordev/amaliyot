<template>
    <ModalCentered
        :Title="$t('Create')"
        ModalName="groupCreate"
        :isModalFooter="false"
    >
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ $t("Name") }}</th>
                                <th>{{ $t("Control") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(student, i) in waitStudents">
                                <th scope="row">{{ i + 1 }}</th>
                                <td>
                                    {{ student.first_name }}
                                    {{ student.last_name }}
                                </td>
                                <td>
                                    <button
                                    v-if="!studentsArr.includes(student.id)"
                                        @click="addStudent(student.id)"
                                        type="button"
                                        class="btn btn-outline-success waves-effect waves-light"
                                    >
                                        Qo'shish
                                    </button>

                                     <button
                                     v-else
                                        @click="addStudent(student.id)"
                                        type="button"
                                        class="btn btn-outline-danger waves-effect waves-light"
                                    >
                                        O'chirish
                                    </button>  
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </BaseBox>

            <BtnBox>
                <button
                    type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal"
                >
                    {{ $t("Close") }}</button
                >&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="create()">{{
                    $t("Save")
                }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import { groupCreate, groupShow, groupStudentCreate } from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";
import { sciences, teachers,students } from "../../helpers/api";

export default {
    components: {
        ImageInput,
        DefaultSelect,
        PrimaryBtn,
        BtnBox,
        ModalCentered,
        PrimaryButton,
        DefaultInput,
        Page,
    },
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    props: {
        waitStudents: Object,
        group: Object,
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            column: "id",
            type: "desc",
            errors: [],
            loader: false,
            image: "",
            name: "",
            room: "", 
            science_id: "",
            teacher_id: "",
            time: "",
            days: "",
            studentsArr: [],
        };
    },
    methods: {
        addStudent(id) {
            if(this.studentsArr.includes(id)){
                this.studentsArr=this.studentsArr.filter(e=>e !=id);
            }else{
                this.studentsArr.push(id);
            }
        },
         async create() {
            try {
                this.loader = true;
                let data = {
                students: this.studentsArr,
                group_id:   this.group.id
                };

                const response = await groupStudentCreate(data);
                if (response.status) {
                    Alert('success', this.$t('create'));
                    this.studentsArr=[];

                    this.loader = false;
                    this.counterStore.hiddenModal('groupCreate');
                    this.$emit('onCreate', true);
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.$t('formError'));
                this.loader = false;
                return false;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
                return false;
            }
        }
    },
    watch: {
        Item() {
            this.save();
        },
    },
};
</script>

<style scoped></style>
