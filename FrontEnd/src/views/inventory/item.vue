<template>
  <div class="app-container">
    <h1>
      {{ inventoryData.ItemCode }} - {{ inventoryData.Title }},
      {{ inventoryData.ManufacturerName }}
      {{ inventoryData.Type }}
    </h1>
    <el-card>
      <el-container>
        <el-aside>
          <el-image style="width: 250px;" :src="inventoryData.PicturePath" :fit="fit" />
        </el-aside>
        <el-main>
          <p>
            <b>Status:</b>
            {{ inventoryData.Status }}
          </p>
          <p>
            <b>Category:</b>
            {{ inventoryData.CategoryName }}
          </p>
        </el-main>
        <el-main>
          <p>
            <b>Serial Number:</b>
            {{ inventoryData.SerialNumber }}
          </p>
        </el-main>
      </el-container>
      <template v-if="inventoryData.Description">
        <h3>Description</h3>
        <pre>
          <div class="Description-content" v-html="inventoryData.Description" />
        </pre>
      </template>
      <template v-if="inventoryData.Note">
        <h3>Note</h3>
        <pre>
          <div class="Note-content" v-html="inventoryData.Note" />
        </pre>
      </template>
      <h3>Attributes</h3>
      <el-table :data="inventoryData.Attribute" style="width: 100%" border :cell-style="{ padding: '0', height: '20px' }">
        <el-table-column prop="Name" label="Name" sortable />
        <el-table-column prop="Value" label="Value" sortable />
        <el-table-column prop="Description" label="Description" />
      </el-table>
    </el-card>

    <el-card>
      <h3>Accessories</h3>
      <template v-permission="['Inventory_Accessory_Edit']">
        <el-button
          type="primary"
          icon="el-icon-plus"
          circle
          style="margin-top: 00px; margin-bottom: 20px"
          @click="showEditAccessoryDialog(null)"
        />
      </template>
      <el-table :data="inventoryData.Accessory" style="width: 100%" border :cell-style="{ padding: '0', height: '20px' }">
        <el-table-column prop="ItemCode" label="Barcode" width="120" sortable />
        <el-table-column prop="Description" label="Description" sortable />
        <el-table-column prop="Note" label="Note" sortable />
        <el-table-column prop="Labeled" label="Labeled" width="120" sortable>
          <template slot-scope="{ row }">
            {{ row.Labeled }}
          </template>
        </el-table-column>
        <template v-permission="['Inventory_Accessory_Edit']">
          <el-table-column label="Edit" width="50">
            <template slot-scope="{ row }">
              <el-button
                size="mini"
                type="primary"
                icon="el-icon-edit"
                circle
                style="margin-top: 5px; margin-bottom: 5px"
                @click="showEditAccessoryDialog(row.AccessoryNumber)"
              />
            </template>
          </el-table-column>
        </template>
      </el-table>
    </el-card>

    <el-card>
      <h3>Documents</h3>
      <editDocumentsList
        attach="InventoryDocument"
        :barcode="inventoryData.ItemCode"
        @change="getInventoryData()"
      />
      <documentsList :documents="inventoryData.Documents" />
    </el-card>

    <el-card>
      <h3>Location</h3>
      <el-divider />
      <el-row>
        <el-col :span="4">
          <p><b>Location: </b></p>
          <p><b>Location Path: </b></p>
        </el-col>
        <el-col :span="8">
          <p>{{ inventoryData.Location.Name }}</p>
          <p>{{ inventoryData.Location.Path }}</p>
        </el-col>
        <el-col :span="4">
          <p><b>Home Location: </b></p>
          <p><b>Home Location Path: </b></p>
        </el-col>
        <el-col :span="8">
          <p>{{ inventoryData.Location.HomeName }}</p>
          <p>{{ inventoryData.Location.HomePath }}</p>
        </el-col>
      </el-row>

      <el-button v-permission="['Location_Transfer']" style="margin-top: 20px" @click="showLocationTransferDialog()">
        Location Transfer
      </el-button>
    </el-card>

    <el-card>
      <h3>Purchase Information</h3>
      <template v-permission="['Inventory_Accessory_Edit']">
        <el-button
          type="primary"
          icon="el-icon-edit"
          circle
          style="margin-top: 00px; margin-bottom: 20px"
          @click="showEditPurchaseDialog(null)"
        />
      </template>
      <el-table :data="inventoryData.PurchaseInformation.Item" style="width: 100%" border :cell-style="{ padding: '0', height: '20px' }">
        <el-table-column prop="PurchaseOrderBarcode" label="Po No" width="140" sortable>
          <template slot-scope="{ row }">
            <router-link
              :to="'/purchasing/edit/' + row.PurchaseOrderBarcode"
              class="link-type"
            >
              <span>{{ row.PurchaseOrderBarcode }}</span>
            </router-link>
          </template>
        </el-table-column>
        <el-table-column prop="CostType" label="Type" width="140" sortable />
        <el-table-column prop="Quantity" label="Quantity" width="120" sortable />
        <el-table-column prop="Description" label="Description" sortable />
        <el-table-column prop="Price" label="Price" width="140" align="right" header-align="left">
          <template slot-scope="{ row }">
            {{ row.Price }} {{ row.Currency }}
          </template>
        </el-table-column>
        <el-table-column prop="PurchaseDate" label="Date" width="140" sortable />
        <el-table-column prop="Supplier" label="Supplier" width="200" sortable>
          <template slot-scope="{ row }">
            <router-link
              :to="'/vendor/view/' + row.SupplierId"
              class="link-type"
            >
              <span>{{ row.SupplierName }}</span>
            </router-link>
          </template>
        </el-table-column>
        <el-table-column prop="SupplierPartNumber" label="Part Number" width="200" sortable />
        <el-table-column prop="OrderReference" label="Order Reference" width="200" sortable />
      </el-table>

      <p>
        <b>Total Purchase Cost:</b>
        {{ inventoryData.PurchaseInformation.Total.PurchaseCost }} {{ inventoryData.PurchaseInformation.Total.Currency }}
      </p>
      <p>
        <b>Total Maintenance Cost:</b>
        {{ inventoryData.PurchaseInformation.Total.MaintenanceCost }} {{ inventoryData.PurchaseInformation.Total.Currency }}
      </p>
      <p>
        <b>Total Cost of Ownership:</b>
        {{ inventoryData.PurchaseInformation.Total.CostOfOwnership }} {{ inventoryData.PurchaseInformation.Total.Currency }}
      </p>
    </el-card>

    <el-card>
      <h3>History</h3>
      <template v-permission="['Inventory_History_Create']">
        <el-button
          type="primary"
          icon="el-icon-plus"
          circle
          style="margin-top: 20px; margin-bottom: 20px"
          @click="showEditHistoryDialog(null)"
        />
      </template>
      <el-timeline reverse="true">
        <el-timeline-item
          v-for="(line, index) in inventoryData.History"
          :key="index"
          :color="line.color"
          :timestamp="line.Date"
          placement="top"
        >
          <el-card>
            <el-col class="line" :span="20">
              <b>{{ line.Type }}</b>
              <p>{{ line.Description }}</p>
              <p v-for="(doc, index2) in line.Documents" :key="index2">
                <a :href="doc.Path" target="blank">
                  <el-button icon="el-icon-document">{{ doc.Name }}</el-button>
                </a>
              </p>
              <p v-if="line.NextDate">Next {{ line.Type }}: {{ line.NextDate }}</p>
            </el-col>
            <el-col class="line" :span="4">
              <template v-if="line.EditToken != NULL">
                <el-button style="margin: 20px" type="primary" icon="el-icon-edit" circle @click="showEditHistoryDialog(line.EditToken)" />
              </template>
            </el-col>
          </el-card>
        </el-timeline-item>
      </el-timeline>
    </el-card>

    <historyEditDataDialog
      :inventory-number="inventoryData.ItemCode"
      :visible.sync="historyEditDialogVisible"
      :edit-token="historyEditToken"
      @change="getInventoryData()"
    />

    <accessoryEditDataDialog
      :inventory-number="inventoryData.ItemCode "
      :accessory-number="accessoryCode"
      :visible.sync="accessoryEditDialogVisible"
      @change="getInventoryData()"
    />

    <purchaseEditDataDialog
      :inventory-number="inventoryData.ItemCode"
      :visible.sync="purchaseEditDataDialogVisible"
      @change="getInventoryData()"
    />

    <locationTransferDialog
      :barcode="inventoryData.ItemCode"
      :visible.sync="locationTransferDialogVisible"
      @change="getInventoryData()"
    />

  </div>
</template>

<script>
import permission from '@/directive/permission/index.js'
import documentsList from '@/views/document/components/documentsList'
import editDocumentsList from '@/views/document/components/editDocumentsList'

import historyEditDataDialog from './components/historyDialog'
import accessoryEditDataDialog from './components/accessoryDialog'
import purchaseEditDataDialog from './components/purchaseDialog'

import locationTransferDialog from '@/components/Location/locationTransferDialog'

import Inventory from '@/api/inventory'
const inventory = new Inventory()

export default {
  name: 'InventoryView',
  components: { documentsList, editDocumentsList, historyEditDataDialog, accessoryEditDataDialog, purchaseEditDataDialog, locationTransferDialog },
  directives: { permission },
  data() {
    return {
      inventoryData: Object.assign({}, inventory.itemReturn),

      historyEditDialogVisible: false,
      historyEditToken: null,

      accessoryEditDialogVisible: false,
      accessoryCode: null,

      purchaseEditDataDialogVisible: false,

      locationTransferDialogVisible: false
    }
  },
  async mounted() {
    await this.getInventoryData()
    this.setTitle()
  },
  created() {
    // Why need to make a copy of this.$route here?
    // Because if you enter this page and quickly switch tag, may be in the execution of the setTagsViewTitle function, this.$route is no longer pointing to the current page
    // https://github.com/PanJiaChen/vue-element-admin/issues/1221
    this.tempRoute = Object.assign({}, this.$route)
  },
  methods: {
    setTitle() {
      const route = Object.assign({}, this.tempRoute, {
        title: `${this.inventoryData.ItemCode}`
      })
      this.$store.dispatch('tagsView/updateVisitedView', route)
      document.title = `${this.inventoryData.ItemCode} - ${this.inventoryData.Title}`
    },
    showLocationTransferDialog() {
      this.locationTransferDialogVisible = true
    },
    async getInventoryData() {
      this.inventoryData = await inventory.item(this.$route.params.invNo)
    },
    showEditAccessoryDialog(accessoryCode) {
      this.accessoryCode = accessoryCode
      this.accessoryEditDialogVisible = true
    },
    showEditHistoryDialog(editToken) {
      this.historyEditToken = editToken
      this.historyEditDialogVisible = true
    },
    showEditPurchaseDialog() {
      this.purchaseEditDataDialogVisible = true
    }
  }
}
</script>

<style scoped>
.el-aside {
  background-color: #ffffff;
  color: #333;
  text-align: center;
}

.el-main {
  color: #333;
}
</style>

<style>
.el-card {
  margin-top: 20px;
}
</style>
