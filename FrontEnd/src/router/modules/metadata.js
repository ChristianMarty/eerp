import Layout from '@/layout'

const partsMetaRouter = {
  path: '/metadata',
  component: Layout,
  meta: {
    title: 'Metadata',
    icon: 'component'
  },
  children: [
    {
      path: 'packageBrowser',
      component: () => import('@/views/metadata/packageBrowser'),
      name: 'packageBrowser',
      meta: { title: 'Packages', icon: 'list' }
    },
    {
      path: 'attributeBrowser',
      component: () => import('@/views/metadata/attributeBrowser'),
      name: 'attributeBrowser',
      meta: { title: 'Attributes', icon: 'list' }
    },
    {
      path: 'categoryBrowser',
      component: () => import('@/views/metadata/category.vue'),
      name: 'categoryBrowser',
      meta: { title: 'Categories', icon: 'list' }
    }
  ]
}
export default partsMetaRouter
