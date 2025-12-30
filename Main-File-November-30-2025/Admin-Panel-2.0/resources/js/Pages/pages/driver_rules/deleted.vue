<template>
  <Layout>
    <PageHeader :title="$t('deleted-driver-rules')" />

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
                  <th scope="col">{{ $t('deleted_at') }}</th>
                  <th scope="col">{{ $t('action') }}</th>
                </tr>
              </thead>

              <tbody v-if="results.length > 0">
                <tr v-for="item in results" :key="item.id">
                  <td>{{ item.title }}</td>
                  <td class="text-muted small">{{ item.description }}</td>
                  <td>{{ item.deleted_at ? new Date(item.deleted_at).toLocaleString() : '-' }}</td>
                  <td>
                    <button v-if="permissions.includes('deleted-driver-rules')" class="btn btn-soft-success btn-sm m-1" @click.prevent="restore(item.id)" :disabled="restoringId === item.id" data-bs-toggle="tooltip" v-b-tooltip.hover :title="$t('restore')">
                      <i class="ri-restart-line fs-16"></i>
                    </button>
                    <button v-if="permissions.includes('deleted-driver-rules')" class="btn btn-soft-danger btn-sm m-1" @click.prevent="deletePermanent(item.id)" :disabled="deletingId === item.id" data-bs-toggle="tooltip" v-b-tooltip.hover :title="$t('delete')">
                      <i class="ri-delete-bin-line fs-16"></i>
                    </button>
                  </td>
                </tr>
              </tbody>

              <tbody v-else>
                <tr>
                  <td colspan="4" class="text-center">
                    <img src="@assets/images/search-file.gif" alt="No data" style="width:100px" />
                    <h5> {{ $t('no_deleted_driver_rules') || $t('no_data_found') }}</h5>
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
import Layout from "@/Layouts/main.vue";
import PageHeader from "@/Components/page-header.vue";
import searchbar from "@/Components/widgets/searchbar.vue";
import axios from "axios";
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useStore } from 'vuex';

export default {
  components: { Layout, PageHeader, searchbar },
  setup() {
    const results = ref([]);
    const paginator = ref(null);
    const loading = ref(true);
    const searchTerm = ref('');
    const limit = ref(10);
    const restoringId = ref(null);

    const fetchDatas = async (page = 1) => {
      loading.value = true;
      try {
        const params = { limit: limit.value, search: searchTerm.value, page };
        const res = await axios.get('/deleted-driver-rules/list', { params });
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
    const store = useStore();
    const permissions = computed(() => store.getters.permissions || []);

    const restore = async (id) => {
      if (!confirm(t('are_you_sure') || 'Are you sure?')) return;
      try {
        restoringId.value = id;
        await axios.post(`/deleted-driver-rules/restore/${id}`);
        restoringId.value = null;
        fetchDatas();
      } catch (err) {
        console.error(err);
        alert(t('failed_to_restore') || 'Restore failed');
      }
    };

    const deletingId = ref(null);

    const deletePermanent = async (id) => {
      if (!confirm(t('are_you_sure') || 'Are you sure?')) return;
      try {
        deletingId.value = id;
        await axios.post(`/deleted-driver-rules/delete/${id}`);
        deletingId.value = null;
        fetchDatas();
      } catch (err) {
        console.error(err);
        alert(t('failed_to_delete') || 'Delete failed');
      }
    };

    onMounted(fetchDatas);

    return { results, paginator, loading, fetchSearch, limit, restoringId, restore, deletingId, deletePermanent, permissions };
  }
};
</script>