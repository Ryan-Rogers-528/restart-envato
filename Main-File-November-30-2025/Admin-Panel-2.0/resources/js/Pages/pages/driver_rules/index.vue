<template>
  <Layout>
    <PageHeader :title="$t('driver-rules')" />

    <div class="card-header">
      <div class="row">
        <div class="col-sm-6">
          <div class="d-flex align-items-center">
            <label class="me-2">{{ $t('show') || 'Show' }}</label>
            <select class="form-select form-select-sm w-auto" v-model.number="limit" @change="fetchDatas">
              <option :value="10">10</option>
              <option :value="25">25</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>

            <Link href="/all-driver-rules/create" v-if="permissions.includes('all-driver-rules')" class="btn btn-primary btn-sm ms-3">
              <i class="ri-add-line align-bottom me-1"></i> {{ $t('Add Driver Rule') || 'Add Rule' }}
            </Link>
          </div>
        </div>

        <div class="col-sm-6">
          <div class="float-end">
            <searchbar placeholder="search" @search="fetchSearch" />
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="loading">Loading…</div>
        <div v-else>
          <div class="table-responsive">
            <table class="table align-middle table-nowrap mb-0">
              <thead class="table-active">
                <tr>
                  <th scope="col">{{ $t('title') }}</th>
                  <th scope="col">{{ $t('description') }}</th>
                  <th scope="col">{{ $t('status') }}</th>
                  <th scope="col">{{ $t('action') }}</th>
                </tr>
              </thead>

              <tbody v-if="results.length > 0">
                <tr v-for="item in results" :key="item.id">
                  <td>
                    <div class="d-flex">
                      <div class="flex-grow-1">{{ item.title }}</div>
                    </div>
                  </td>

                  <td class="text-muted small">{{ item.description }}</td>

                  <td>
                    <div :class="{ 'form-check': true, 'form-switch': true, 'form-switch-md': true, 'form-switch-success': item.active }">
                      <input class="form-check-input" type="checkbox" role="switch" @click.prevent="toggleStatus(item)" :id="'status_'+item.id" :checked="item.active" />
                    </div>
                  </td>

                  <td>
                    <a :href="`/all-driver-rules/edit/${item.id}`" class="btn btn-soft-warning btn-sm m-1" data-bs-toggle="tooltip" v-b-tooltip.hover :title="$t('edit')">
                      <i class="ri-pencil-line fs-16"></i>
                    </a>
                    <button class="btn btn-soft-danger btn-sm m-1" @click.prevent="remove(item)" data-bs-toggle="tooltip" v-b-tooltip.hover :title="$t('delete')">
                      <i class="ri-delete-bin-line fs-16"></i>
                    </button>
                  </td>
                </tr>
              </tbody>

              <tbody v-else>
                <tr>
                  <td colspan="4" class="text-center">
                    <img src="@assets/images/search-file.gif" alt="No data" style="width:100px" />
                    <h5> {{ $t('no_data_found') }}</h5>
                  </td>
                </tr>
              </tbody>

            </table>
          </div>

          <div class="mt-3" v-if="paginator && paginator.total">
            <small class="text-muted">{{ paginator.total }} {{ $t('entries') }}</small>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import Layout from "@/Layouts/main.vue";
import PageHeader from "@/Components/page-header.vue";
import searchbar from "@/Components/widgets/searchbar.vue";
import axios from "axios";
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useStore } from 'vuex';

export default {
  components: { Layout, PageHeader, Link, searchbar },
  setup() {
    const store = useStore();
    const permissions = computed(() => store.getters.permissions || []);

    const results = ref([]);
    const paginator = ref(null);
    const loading = ref(true);
    const searchTerm = ref('');
    const limit = ref(10);

    const fetchDatas = async (page = 1) => {
      loading.value = true;
      try {
        const params = { limit: limit.value, search: searchTerm.value, page };
        const res = await axios.get('/all-driver-rules/list', { params });
        results.value = res.data.results || [];
        paginator.value = res.data.paginator || null;
      } catch (e) {
        console.error(e);
      } finally {
        loading.value = false;
      }
    };

    const fetchSearch = async (value) => {
      searchTerm.value = value;
      fetchDatas();
    };

    const { t } = useI18n();

    const remove = async (item) => {
      if (!confirm(t('are_you_sure') || 'Are you sure?')) return;
      try {
        await axios.post(`/all-driver-rules/delete/${item.id}`);
        fetchDatas();
      } catch (err) {
        console.error(err);
        alert(t('failed_to_delete') || 'Delete failed');
      }
    };

    const toggleStatus = async (item) => {
      await axios.post(`/all-driver-rules/toggle-status/${item.id}`, { id: item.id, status: !item.active });
      fetchDatas();
    };

    onMounted(fetchDatas);

    return { results, paginator, loading, remove, toggleStatus, fetchSearch, limit, permissions };
  }
};
</script>