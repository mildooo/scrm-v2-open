<template>
  <div class="page-container">
    <div class="page-header">
      <h2>客户管理</h2>
      <el-button type="primary" @click="handleAdd">
        <el-icon><Plus /></el-icon> 新增客户
      </el-button>
    </div>

    <!-- 搜索 -->
    <div class="page-card" style="margin-bottom: 16px">
      <el-form inline>
        <el-form-item label="关键词">
          <el-input v-model="query.keyword" placeholder="姓名/手机号/微信" clearable @keyup.enter="loadData" />
        </el-form-item>
        <el-form-item label="标签">
          <el-select v-model="query.tag" placeholder="全部" clearable style="width: 140px">
            <el-option v-for="t in tags" :key="t.id" :label="t.name" :value="t.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="来源">
          <el-select v-model="query.source" placeholder="全部" clearable style="width: 140px">
            <el-option v-for="c in channels" :key="c.code" :label="c.name" :value="c.code" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="loadData">查询</el-button>
          <el-button @click="resetQuery">重置</el-button>
        </el-form-item>
      </el-form>
    </div>

    <!-- 表格 -->
    <div class="page-card">
      <el-table v-loading="loading" :data="list" stripe>
        <el-table-column prop="id" label="ID" width="70" />
        <el-table-column prop="name" label="姓名" width="100" />
        <el-table-column prop="phone" label="手机号" width="130" />
        <el-table-column label="标签" width="200">
          <template #default="{ row }">
            <el-tag
              v-for="t in row.tag_names"
              :key="t.id"
              :color="t.color"
              size="small"
              style="margin-right: 4px; color: #fff"
            >
              {{ t.name }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="source_name" label="来源" width="120" />
        <el-table-column prop="gender_text" label="性别" width="70" align="center" />
        <el-table-column prop="create_time" label="创建时间" width="170">
          <template #default="{ row }">
            {{ formatTime(row.create_time) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" fixed="right">
          <template #default="{ row }">
            <el-button link type="primary" @click="handleEdit(row)">编辑</el-button>
            <el-button link type="danger" @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-model:current-page="query.page"
        v-model:page-size="query.page_size"
        :total="total"
        :page-sizes="[20, 50, 100]"
        layout="total, sizes, prev, pager, next, jumper"
        style="margin-top: 16px; justify-content: flex-end"
        @current-change="loadData"
        @size-change="loadData"
      />
    </div>

    <!-- 编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="form.id ? '编辑客户' : '新增客户'" width="540px">
      <el-form ref="formRef" :model="form" :rules="rules" label-width="80px">
        <el-form-item label="姓名" prop="name">
          <el-input v-model="form.name" />
        </el-form-item>
        <el-form-item label="手机号" prop="phone">
          <el-input v-model="form.phone" />
        </el-form-item>
        <el-form-item label="微信号">
          <el-input v-model="form.wechat" />
        </el-form-item>
        <el-form-item label="性别">
          <el-radio-group v-model="form.gender">
            <el-radio :value="0">未知</el-radio>
            <el-radio :value="1">男</el-radio>
            <el-radio :value="2">女</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="来源">
          <el-select v-model="form.source" placeholder="请选择" clearable style="width: 100%">
            <el-option v-for="c in channels" :key="c.code" :label="c.name" :value="c.code" />
          </el-select>
        </el-form-item>
        <el-form-item label="标签">
          <el-select v-model="form.tag" multiple style="width: 100%">
            <el-option v-for="t in tags" :key="t.id" :label="t.name" :value="t.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="备注">
          <el-input v-model="form.remark" type="textarea" :rows="3" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" :loading="submitting" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance } from 'element-plus'
import {
  getCustomerList,
  createCustomer,
  updateCustomer,
  deleteCustomer,
  type Customer,
  type CustomerListParams,
} from '@/api/customer'
import { getAllTags, type Tag } from '@/api/tag'
import { getAllChannels, type ChannelCode } from '@/api/channel'

const loading = ref(false)
const submitting = ref(false)
const list = ref<Customer[]>([])
const total = ref(0)
const tags = ref<Tag[]>([])
const channels = ref<ChannelCode[]>([])
const dialogVisible = ref(false)
const formRef = ref<FormInstance>()

const query = reactive<CustomerListParams>({ page: 1, page_size: 20, keyword: '', tag: undefined, source: '' })
const form = reactive<Partial<Customer>>({ gender: 0, status: 1 })
const rules = {
  name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
  phone: [
    { required: true, message: '请输入手机号', trigger: 'blur' },
    { pattern: /^1[3-9]\d{9}$/, message: '手机号格式错误', trigger: 'blur' },
  ],
}

function formatTime(ts: number) {
  if (!ts) return '-'
  const d = new Date(ts * 1000)
  return d.toLocaleString('zh-CN', { hour12: false })
}

async function loadData() {
  loading.value = true
  try {
    const res = await getCustomerList(query)
    list.value = res.data.list
    total.value = res.data.total
  } finally {
    loading.value = false
  }
}

function resetQuery() {
  Object.assign(query, { page: 1, page_size: 20, keyword: '', tag: undefined, source: '' })
  loadData()
}

function handleAdd() {
  Object.assign(form, { id: undefined, name: '', phone: '', wechat: '', gender: 0, source: '', tag: [], remark: '' })
  dialogVisible.value = true
}

function handleEdit(row: Customer) {
  Object.assign(form, {
    ...row,
    tag: row.tag ? row.tag.split(',').map(Number) : [],
  })
  dialogVisible.value = true
}

async function handleSubmit() {
  if (!formRef.value) return
  await formRef.value.validate(async (valid) => {
    if (!valid) return
    submitting.value = true
    try {
      const data = { ...form, tag: Array.isArray(form.tag) ? form.tag.join(',') : form.tag }
      if (form.id) {
        await updateCustomer(form.id, data)
        ElMessage.success('更新成功')
      } else {
        await createCustomer(data)
        ElMessage.success('创建成功')
      }
      dialogVisible.value = false
      loadData()
    } finally {
      submitting.value = false
    }
  })
}

async function handleDelete(row: Customer) {
  await ElMessageBox.confirm(`确定删除客户「${row.name}」？`, '提示', { type: 'warning' })
  await deleteCustomer(row.id)
  ElMessage.success('已删除')
  loadData()
}

onMounted(async () => {
  const [tagsRes, chRes] = await Promise.all([getAllTags(), getAllChannels()])
  tags.value = tagsRes.data
  channels.value = chRes.data
  loadData()
})
</script>
