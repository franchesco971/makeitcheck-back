import * as React from 'react';
import { AutoComplete, InputGroup } from 'rsuite';
import SearchIcon from '@rsuite/icons/Search';
import { RouteComponentProps, useHistory } from 'react-router';
import { ItemDataType } from 'rsuite/lib/@types/common';
import ProjectService from '../../services/Project.service';
import Project from '../../models/Project';
import UserService from '../../services/User.service';

interface SearchBarProps {
    
}

interface ItemType {
    type: string,
    item: string
}

interface FilterType {
    value: string,
    item: ItemDataType
}
 
// class SearchBar extends React.Component<SearchBarProps> {
const SearchBar = () => {
    const styles = {
        width: 400,
        marginBottom: 10
      };

    const [projects, setProjects] = React.useState([] as Project[])
    // let testValues = [{label:"test", value:"test"}, {label:"test1", value:"test1"}, {label:"test2", value:"test2"}, {label:"test3", value:"test3"}];
    const [searchItems, setSearchItems] = React.useState([] as ItemDataType[])
    // const [projectItems, setProjectItems] = React.useState(testValues)

    const history = useHistory();

    const RenderMenuItem: React.FunctionComponent<ItemDataType> = (item) => { 

        // console.log(item.value + "-" + item.groupBy)
        let key = item.value + "-" + item.groupBy;
        return (
            <div key={key}>
                { item.parent?.label ? 
                <div key={key}>
                    <div style={{color:"red"}}>{item.parent.label}</div>
                    <div>{item.label} : {item.value}</div>
                </div> : 
                <div key={key}>{item.label} : {item.value}</div>
                }
            </div>
          )
    }
    
    const SearchProjects = async (value: string, searchEvent: React.SyntheticEvent) => {
        // console.log('change')
        // let projectItems = [
        //     {label:"test", value:"test"}, 
        //     {label:"test1", value:"test1"}, 
        //     {label:"test2", value:"test2"}, 
        //     {label:"test3", value:"test3"},
        //     {label:"test4", value:"test4"}
        // ];
        if (value.length > 3) {
            // console.log('change > 3')
            let projects = await ProjectService.getProjects(value, "search");
            // console.log(projects)
            let searchItems = [] as ItemDataType[];
            // let searchItemTitle = {label: "project" + value, value : "Project", children: [] as ItemDataType[]}
            // let searchItemTitle = {label: "project" + value, value : "Project", groupBy: "Project"}
            // let searchItemTitle = {label: "project" + value, value : "project"}
            let searchItemTitle = {label: 'Project', value : 'title'}
            // searchItems.push(searchItemTitle)
            // searchItems.push({label: "project" + value, value : "Project", groupBy: "Project"})
            projects.map((project, index) => {
                let event = project.event
                // let value = event.label + " " + project.id + "-" + event.id
                // console.log(String(project.id))
                // searchItems.push({label: "project", value : "title"})
                let group = "project"
                let item = {label: event.label + " : " + project.title, value: String(project.id) + "-" + group, parent: {} as ItemDataType, groupBy: group}
                // console.log(index, project.title)
                if (index == 0) {
                    item.parent = searchItemTitle
                }
                
                searchItems.push(item)
                // searchItems.push({label: event.label + " : " + project.title, value: String(project.id), parent: {} as ItemDataType})
                // searchItems.push({label: event.label + " : " + project.title, value: String(project.id)})
                // searchItems.push({label: event.label + " : " + project.title, value: String(project.id), groupBy: "project"})
                // searchItemTitle.children.push({label: event.label + " : " + project.title, value: String(project.id)})
                // projectItems.push({label: value , value: value})
            })
            // console.log(searchItems)
            // searchItems.push(searchItemTitle)
            setProjects(projects)
            // let items = [1,2,3,4,5]
            // items.map((item) => {
            //     projectItems.push({label: "test " + item , value: "test " + item })
            // })
            // for (let index = 0; index < 6; index++) {
            //     projectItems.push({label: "test " + index , value: "test " + index })
                
            // }
            // console.log(projectItems)
            // setProjectItems(projectItems)

            let profils = await UserService.getUsers(value, "simple");
            // console.log(profils)
            // let userItems = [] as ItemDataType[];
            searchItemTitle = {label: "Profil", value : "title"}
            // searchItemTitle = {label: "profil" + value, value : "Profil", children: [] as ItemDataType[]}
            // searchItemTitle = {label: "profil" + value, value : "Profil"}
            // searchItems.push(searchItemTitle)
            profils.map((profil, index) => {
                // let event = project.event
                // let value = event.label + " " + project.id + "-" + event.id
                // console.log(value)
                let group = "profil"
                let item = {label: profil.username, value: String(profil.id) + "-" + group, parent: {} as ItemDataType, groupBy: group}
                // item.parent = searchItemTitle
                if (index == 0) {
                    item.parent = searchItemTitle
                }
                searchItems.push(item)
                // searchItems.push({label: profil.username, value: String(profil.id), groupBy: "profil"})
                // searchItems.push({label: profil.username, value: String(profil.id)+"2", groupBy: "project"})
                // searchItemTitle.children.push({label: profil.username, value: String(profil.id), groupBy: "profil"})
                // projectItems.push({label: value , value: value})
            })
            // searchItems.push(searchItemTitle)
            // setProjects(projects)
            // let items = [1,2,3,4,5]
            // items.map((item) => {
            //     projectItems.push({label: "test " + item , value: "test " + item })
            // })
            // for (let index = 0; index < 6; index++) {
            //     projectItems.push({label: "test " + index , value: "test " + index })
                
            // }
            // console.log(searchItems)
            setSearchItems(searchItems)
        }    
    }

    const selectProject = (item: ItemDataType, event: React.SyntheticEvent<HTMLElement>) => {
        // console.log(event)
        // console.log(item);
        const id = item.value.split('-')[0];
        if (item.groupBy) {
            // console.log(item.groupBy);
            history.push("/" + item.groupBy + "/" + id);
        }
    }

    // state = { :  }
    // render() { 
        return (  
            <div id="search">
                <form action="">
                    {/* <input type="text" name="search" id="input_search" />
                    <button type="submit">Chercher</button> */}
                    <InputGroup style={styles}>
                        <AutoComplete data={searchItems} renderItem={RenderMenuItem} 
                            onChange={(value: string, event: React.SyntheticEvent) => SearchProjects(value, event)} 
                            onSelect={(item: ItemDataType, event: React.SyntheticEvent<HTMLElement>) => selectProject(item, event)}
                        />
                        <InputGroup.Button>
                            <SearchIcon />
                        </InputGroup.Button>
                    </InputGroup>
                </form>
            </div>
        );
    // }
}
 
export default SearchBar;