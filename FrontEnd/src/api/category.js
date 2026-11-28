import eerpApi from '@/api/apiQuery'

class Category {
  list(baseClassId = 0, includeParent = false, showHidden = false) {
    return new Promise((resolve, reject) => {
      eerpApi({
        url: '/category',
        method: 'get',
        params: {
          ClassId: baseClassId,
          ShowHidden: showHidden,
          IncludeParent: includeParent
        }
      }).then(response => {
        if (response.error == null) {
          resolve(response.data)
        } else {
          reject(response.error)
        }
      })
    })
  }
}
export default Category
