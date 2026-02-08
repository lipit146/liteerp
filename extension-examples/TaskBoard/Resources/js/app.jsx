import React, { useEffect, useState } from "react";
import DashboardLayout from "@/react/layouts/DashboardLayout";
import { InputForm } from "@/react/components/UI/Input/InputForm";
import { usePopup } from "@/react/components/popups/PopupContext";
import TaskBoardService from "./services/taskBoardService";

export default function App() {
    const { openPopup } = usePopup();
    const [boards, setBoards] = useState([]);
    const [lists, setLists] = useState([]);
    const [cards, setCards] = useState([]);
    const [selected, setSelected] = useState(null);
    const [comments, setComments] = useState([]);
    const [commentText, setCommentText] = useState("");
    const [state, setState] = useState({
        board: "default",
        list: "todo",
        title: "",
        description: "",
    });

    const load = async () => {
        await TaskBoardService.bootstrap();
        const b = await TaskBoardService.boards();
        setBoards(b);
        const defaultBoard = (state.board && b.some(x => String(x.id) === String(state.board)))
            ? state.board
            : (b[0]?.id ?? '');
        const l = defaultBoard ? await TaskBoardService.lists(defaultBoard) : [];
        setLists(l);
        const defaultList = (state.list && l.some(x => String(x.id) === String(state.list)))
            ? state.list
            : (l[0]?.id ?? '');
        setState(s => ({ ...s, board: defaultBoard, list: defaultList }));
        const c = defaultList ? await TaskBoardService.cards(defaultList) : [];
        setCards(c);
    };
    const submit = async () => {
        await TaskBoardService.createCard({
            title: state.title,
            description: state.description,
            list_id: state.list,
        });
        openPopup({ type: "success", message: "Card created" });
        const c = await TaskBoardService.cards(state.list);
        setCards(c);
    };
    const selectCard = async (card) => {
        setSelected(card);
        const cs = await TaskBoardService.comments(card.id);
        setComments(cs);
    };
    const submitComment = async () => {
        if (!selected) return;
        await TaskBoardService.comment(selected.id, commentText);
        setCommentText("");
        const cs = await TaskBoardService.comments(selected.id);
        setComments(cs);
    };
    useEffect(() => {
        load();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    return (
        <DashboardLayout>
            <div className="container py-4">
                <h4 className="mb-3">Task Board</h4>
                <div className="row g-3">
                    <div className="col-md-4">
                        <label>Board</label>
                        <select
                            className="form-select"
                            value={state.board}
                            onChange={(e) =>
                                setState({ ...state, board: e.target.value })
                            }
                        >
                            {boards.map((b) => (
                                <option key={b.id} value={b.id}>
                                    {b.name}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label>List</label>
                        <select
                            className="form-select"
                            value={state.list}
                            onChange={(e) =>
                                setState({ ...state, list: e.target.value })
                            }
                        >
                            {lists.map((l) => (
                                <option key={l.id} value={l.id}>
                                    {l.name}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>
                <div className="row g-3 mt-3">
                    <div className="col-md-6">
                        <label>Title</label>
                        <InputForm
                            name="title"
                            value={state.title}
                            handleChange={(e) =>
                                setState({ ...state, title: e.target.value })
                            }
                        />
                    </div>
                    <div className="col-md-6">
                        <label>Description</label>
                        <InputForm
                            name="description"
                            value={state.description}
                            handleChange={(e) =>
                                setState({
                                    ...state,
                                    description: e.target.value,
                                })
                            }
                        />
                    </div>
                </div>
                <div className="mt-3">
                    <button className="btn btn-primary" onClick={submit}>
                        Add Card
                    </button>
                </div>
                <div className="mt-4">
                    <h5>Cards</h5>
                    <ul className="list-group">
                        {cards.map((c) => (
                            <li
                                className={
                                    "list-group-item " +
                                    (selected?.id === c.id ? "active" : "")
                                }
                                key={c.id}
                                onClick={() => selectCard(c)}
                                style={{ cursor: "pointer" }}
                            >
                                {c.title}
                            </li>
                        ))}
                    </ul>
                    {selected ? (
                        <div className="mt-3">
                            <h6>Comments</h6>
                            <ul className="list-group">
                                {comments.map((cm) => (
                                    <li className="list-group-item" key={cm.id}>
                                        {cm.content}
                                    </li>
                                ))}
                            </ul>
                            <div className="mt-2">
                                <InputForm
                                    name="comment"
                                    value={commentText}
                                    handleChange={(e) =>
                                        setCommentText(e.target.value)
                                    }
                                />
                                <button
                                    className="btn btn-secondary mt-2"
                                    onClick={submitComment}
                                >
                                    Add Comment
                                </button>
                            </div>
                        </div>
                    ) : null}
                </div>
            </div>
        </DashboardLayout>
    );
}
