// --------------------- groupStudent started--------------------------------------------

export const groupStudents = async () => {
    return  GET('/groupStudent/index');
};
export const groupStudentActives = async () => {
    return  GET('/groupStudent/actives');
};
export const groupStudentPaginates = async (count, page= 1) => {
    return  GET('/groupStudent/paginate/' + count+'?page='+page);
};
export const groupStudentOrderBys = async (column, type) => {
    return  GET('/groupStudent/orderBy/' + column + '/' + type);
};
export const groupStudentShow = async (id) => {
    return  GET('/groupStudent/show/'+id);
};
export const groupStudentCreate = async (data) => {
    return  POST('/groupStudent/create', data );
};
export const groupStudentUpdate = async (id, data) => {
    return  POST('/groupStudent/update/'+id, data );
};
export const groupStudentSearch = async (text) => {
    return  GET('/groupStudent/search/' + text );
};
export const groupStudentDelete = async (id) => {
    return  GET('/groupStudent/delete/'+ id );
};

// --------------------- groupStudent finished --------------------------------------------

