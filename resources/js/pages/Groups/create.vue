<template>
    <ModalCentered :Title="$t('Create')" ModalName="groupCreate" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="$t('ProfilPhoto')"
                    Name="groupCreateImage"
                    @groupCreateImage="image = $event, delete this.errors.image"
                    :Validated="errors"
                />
                 -->

                <div class="row">
            <DefaultInput
                :Label="$t('name')"
                Name="name"
                Type="text"
                :Validated="errors"
                :Value="name"
                @onInput="name = $event, delete this.errors.name"
            />
            <DefaultInput
                :Label="$t('room')"
                Name="room"
                Type="text"
                :Validated="errors"
                :Value="room"
                @onInput="room = $event, delete this.errors.room"
            />
            <DefaultSelect
                        :Label="$t('Science')"
                        Name="science_id"
                        :Validated="errors"
                        :Value="science_id"
                        @onInput="science_id = $event,  delete this.errors.science_id"
                    >
                        <option  :science_id="science_id==null" >---</option>
                        <option v-for="role in fanlar"  :value="role.id" >{{role.name}}</option>
                    </DefaultSelect>
            
            <DefaultSelect
                        :Label="$t('Teacher')"
                        Name="teacher_id"
                        :Validated="errors"
                        :Value="teacher_id"
                        @onInput="teacher_id = $event,  delete this.errors.teacher_id"
                    >
                        <option  :teacher_id="teacher_id==null" >---</option>
                        <option v-for="ustoz in ustozlar"  :value="ustoz.id" >{{ustoz.first_name}}</option>
                    </DefaultSelect>
            <DefaultInput
                :Label="$t('time')"
                Name="time"
                Type="text"
                :Validated="errors"
                :Value="time"
                @onInput="time = $event, delete this.errors.time"
            />
            <DefaultInput
                :Label="$t('days')"
                Name="days"
                Type="text"
                :Validated="errors"
                :Value="days"
                @onInput="days = $event, delete this.errors.days"
            />
                </div>
            </BaseBox>

            <BtnBox>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ $t('Close') }}</button>&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="create()">{{ $t('Save') }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import {
    groupCreate,
    groupShow
} from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";
import { sciences,teachers } from "../../helpers/api";

export default {
    components: {
        ImageInput,
        DefaultSelect,
        PrimaryBtn,
        BtnBox,
        ModalCentered,
        PrimaryButton,
        DefaultInput,
        Page
    },
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    props: {
        Item: Object,
        fanlar: Object,
        ustozlar: Object
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            column: 'id',
            type: 'desc',
            errors: [],
            loader: false,
            image: '',
            name: '',
            room: '',
            science_id: '',
            teacher_id: '',
            time: '',
            days: '',
        };
    },
    methods: {
        
        async show(id) {
            try {
                const response = await groupShow(id);
                this.item = response.data;
                this.name = response.data.name;
                this.room = response.data.room;
                this.science_id = response.data.science_id;
                this.teacher_id = response.data.teacher_id;
                this.time = response.data.time;
                this.days = response.data.days;
            } catch (error) {
                ApiError(this, error);
            }
        },
        async save() {
            this.item = '';
            this.name = '';
            this.room = '';
            this.science_id = null;
            this.teacher_id = null;
            this.time = '';
            this.days = '';
        },
        async create() {
            try {
                this.loader = true;
                let data = {
                name: this.name,
                room: this.room,
                science_id: this.science_id,
                teacher_id: this.teacher_id,
                time: this.time,
                days: this.days,
                };

                const response = await groupCreate(data);
                if (response.status) {
                    Alert('success', this.$t('create'));
                    this.save();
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
        }
    }
}
</script>


<style scoped>
</style>