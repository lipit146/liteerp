import api from "@/react/common/api";

const TaskBoardService = {
  boards: () => api.get("/task-board/boards").then(r => r?.message?.data),
  lists: (boardId) => api.get(`/task-board/boards/${boardId}/lists`).then(r => r?.message?.data),
  cards: (listId) => api.get(`/task-board/lists/${listId}/cards`).then(r => r?.message?.data),
  createCard: (data) => api.post(`/task-board/cards`, data).then(r => r?.message?.data),
  updateCard: (id, data) => api.put(`/task-board/cards/${id}`, data).then(r => r?.message?.data),
  comment: (id, content) => api.post(`/task-board/cards/${id}/comments`, { content }).then(r => r?.message?.data),
  comments: (id) => api.get(`/task-board/cards/${id}/comments`).then(r => r?.message?.data),
  bootstrap: () => api.post(`/task-board/bootstrap`).then(r => r?.message?.status),
};
export default TaskBoardService;
