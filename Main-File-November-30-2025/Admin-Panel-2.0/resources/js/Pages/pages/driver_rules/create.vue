<template>
  <Layout>
    <PageHeader :title="rule ? $t('edit') + ' ' + $t('driver-rules') : $t('create') + ' ' + $t('driver-rules')" />

    <div class="card">
      <div class="card-body">
        <form @submit.prevent="submit">
          <div class="mb-3">
            <label class="form-label">{{ $t('title') }}</label>
            <input v-model="form.title" class="form-control" required />
          </div>

          <div class="mb-3">
            <label class="form-label">{{ $t('description') }}</label>
            <textarea v-model="form.description" class="form-control" rows="4"></textarea>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" v-model="form.active" id="activeCheck" />
            <label class="form-check-label" for="activeCheck">{{ $t('active') }}</label>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ $t('save') }}</button>
            <a href="/all-driver-rules" class="btn btn-secondary">{{ $t('back') }}</a>
          </div>
        </form>
      </div>
    </div>
  </Layout>
</template>

<script>
import Layout from "@/Layouts/main.vue";
import PageHeader from "@/Components/page-header.vue";
import axios from 'axios';
import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';

export default {
  components: { Layout, PageHeader },
  props: {
    rule: { type: Object, required: false },
  },
  setup(props) {
    const form = reactive({
      title: props.rule ? props.rule.title : '',
      description: props.rule ? props.rule.description : '',
      active: props.rule ? !!props.rule.active : true,
    });

    const submit = async () => {
      try {
        if (props.rule && props.rule.id) {
          await axios.post(`/all-driver-rules/update/${props.rule.id}`, form);
        } else {
          await axios.post('/all-driver-rules/store', form);
        }
        router.visit('/all-driver-rules');
      } catch (e) {
        console.error(e);
        alert(e?.response?.data?.message || 'Save failed');
      }
    };

    return { form, submit };
  }
};
</script>
