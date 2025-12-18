<template>
    <ModalCentered :Title="$t('Update')" ModalName="groupstudentUpdate" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="$t('ProfilPhoto')"
                    Name="groupstudentUpdateImage"
                    @groupstudentUpdateImage="image = $event, delete this.errors.image"
                    :Validated="errors"
                    :Image="image"
                />
                 -->

                <div class="row">
                    <DefaultInput
                        :Label="$t('group_id')"
                        Name="group_id"
                        Type="text"
                        :Validated="errors"
                        :Value="group_id"
                        @onInput="group_id = $event, delete this.errors.group_id"
                    />
                    <DefaultInput
                        :Label="$t('student_id')"
                        Name="student_id"
                        Type="text"
                        :Validated="errors"
                        :Value="student_id"
                        @onInput="student_id = $event, delete this.errors.student_id"
                    />
                </div>
            </BaseBox>

            <BtnBox>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ $t('Close') }}</button>&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="update()">{{ $t('Save') }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import {
    groupstudentUpdate,
    groupstudentShow
} from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";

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
        Item: Object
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
            group_id: '',
            student_id: '',
        };
    },
    methods: {
        async show(id) {
            try {
                const response = await groupstudentShow(id);
                this.item = response.data;
                this.group_id = response.data.group_id;
                this.student_id = response.data.student_id;
            } catch (error) {
                ApiError(this, error);
            }
        },
        save(data) {
            this.item = data;
            this.group_id = data.group_id;
            this.student_id = data.student_id;
        },
        async update() {
            try {
                this.loader = true;
                let data = {
                    group_id: this.group_id,
                    student_id: this.student_id,
                };

                const response = await groupstudentUpdate(this.Item.id, data);
                if (response.status) {
                    this.show(response.data.id);
                    Alert('success', this.$t('update'));
                    this.loader = false;
                    this.counterStore.hiddenModal('groupstudentUpdate');
                    this.$emit('onUpdate', true);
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
            this.save(this.Item);
        }
    }
}
</script>

<style scoped>
</style>