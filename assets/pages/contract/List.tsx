import React, { Component, useState } from "react";
import Project from '../../models/Project';
import ProjectService from '../../services/Project.service';
import { Link, RouteComponentProps, useHistory} from 'react-router-dom'
import authService from '../../services/auth.service';
import Contract from "../../models/Contract.";
import ContractService from "../../services/Contract.service";

// interface ChildProps extends RouteComponentProps<any>{
//     mine: boolean
// }

interface MatchParams {
    id: number;
}

const List: React.FC<RouteComponentProps> = ({match}) => {
    const [contracts, setContracts] = useState<Contract[]>([])
    const currentUser = authService.getCurrentUser()
    const history = useHistory();
    const params = match.params as MatchParams

    React.useEffect(() => {
        // console.log(mine)
        async function init() {
            let contracts = []
            // if (mine) {
            //     contracts = await ContractService.getContracts(currentUser?.id.toString(), "", "applicant.id")
            // } else {
                contracts = await ContractService.getContracts(params.id.toString(), '', "project.id")
            // }
            // const tabProjects = projects.map((project) => {
            //     return {label: event.label, value: event.id, groupBy: "event"}
            // })
            setContracts(contracts)
        }
        init()
    // }, [mine])
    }, [])

    return (
        <div>
            <div>List</div>
            <div>
            {
                contracts.map((contract) => (
                    <div key={contract.id}>
                        {contract.id} : {contract.benefit?.label} <Link to={'/requests/' + params.id }>Requests </Link>
                    </div>
                ))
            }
            </div>
        </div>
    )
}

export default List